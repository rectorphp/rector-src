<?php

declare(strict_types=1);

/**
 * Benchmark for the callable check of AddMethodCallBasedStrictParamTypeRector.
 *
 * A private method used as a callable, e.g. [$this, 'someMethod'], is skipped, as the args passed to it are unknown.
 * Searching the whole class for such callables once per private method makes the rule quadratic in the class size.
 *
 * This bench parses a class with many private methods, each called with a typed arg and some used as a callable,
 * and many arrays and strings, attaches scope (as the real run does), then drives refactor() over the class.
 *
 * Run on both branches to compare:
 *   php bench/add_method_call_based_strict_param_type_callable_bench.php
 *
 * Reports CPU time (user+sys), the fastest repeat and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load. The count of typed params is the fingerprint.
 */

use PhpParser\Node\Param;
use PhpParser\Node\Stmt\Class_;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 80; // private methods in the class, each with a public caller holding arrays and strings
const REPEAT = 20;  // outer repeats over the class

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(AddMethodCallBasedStrictParamTypeRector::class);

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $callable = match ($i % 4) {
        0 => "array_map([\$this, 'item{$i}'], \$items);",
        1 => "array_map('self::item{$i}', \$items);",
        default => "array_map('trim', \$items);",
    };

    $source .= <<<PHP
    public function run{$i}(string \$name, array \$items): array
    {
        \$this->item{$i}(\$name);
        \$pairs = [['key', 'value'], ['other', 'run{$i}'], [1, 2], 'some::text'];
        {$callable}

        return [\$pairs, \$items, ['a' => 'b', 'c' => 'd']];
    }

    private function item{$i}(\$value)
    {
        return \$value;
    }


PHP;
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
@unlink($sourceFilePath);

/** @var Class_[] $classes */
$classes = $betterNodeFinder->findInstanceOf($stmts, Class_::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function () use ($rector, $classes): void {
    foreach ($classes as $class) {
        $rector->refactor($class);
    }
};

// warm up once, excluded from timing; it adds the types, so the repeats check every method without a change
$run();

$wallStart = microtime(true);
$cpu = 0.0;
$fastest = INF;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $cpuStart = $cpuSeconds();
    $run();
    $repeatCpu = $cpuSeconds() - $cpuStart;

    $cpu += $repeatCpu;
    $fastest = min($fastest, $repeatCpu);
}

$wall = microtime(true) - $wallStart;

$typedParamCount = count($betterNodeFinder->find(
    $stmts,
    static fn ($node): bool => $node instanceof Param && $node->type !== null
));

printf('methods: %d, repeats: %d, typed params: %d%s', METHODS, REPEAT, $typedParamCount, PHP_EOL);
printf('CPU:  %.4f s  (%.3f ms/refactor), fastest repeat %.3f ms%s', $cpu, $cpu / REPEAT * 1000, $fastest * 1000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
