<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveUnusedPrivateMethodParameterRector caller arg side-effect check.
 *
 * Every caller arg in place of a removed param is checked for a side effect, as the arg is no longer
 * evaluated once removed. This bench measures the cost of that check on a class with private methods
 * that have an unused param, called with a literal, a getter, a closure, a new and a side-effect arg.
 *
 * The rule mutates the class, so the file is parsed again before every repeat, outside of the timing.
 *
 * Run on both branches to compare:
 *   php bench/remove_unused_private_method_parameter_side_effect_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy
 * under concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // private methods with an unused param
const REPEAT = 50;   // outer repeats over the whole file

$rectorConfig = new LazyContainerFactory()->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveUnusedPrivateMethodParameterRector::class);

$args = [
    '1000',
    '$this->getValue()',
    'fn () => $this->value = 5',
    'new \stdClass()',
    'array_shift($queue)',
];

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private int \$value = 0;\n\n";
$source .= "    public function run(array \$queue)\n    {\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= sprintf("        \$this->print%d('line', %s);\n", $i, $args[$i % count($args)]);
}

$source .= "    }\n\n";
$source .= "    private function getValue(): int\n    {\n        return \$this->value;\n    }\n\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    private function print{$i}(string \$name, \$value)\n    {\n        echo \$name;\n    }\n\n";
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$parseClass = static function () use ($testingParser, $betterNodeFinder, $sourceFilePath): Class_ {
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    /** @var Class_ $class */
    $class = $betterNodeFinder->findFirstInstanceOf($stmts, Class_::class);
    return $class;
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up autoloading/reflection caches once, excluded from timing
$rector->refactor($parseClass());

$cpu = 0.0;
$wall = 0.0;
$keptArgs = 0;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $class = $parseClass();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    $rector->refactor($class);

    $cpu += $cpuSeconds() - $cpuStart;
    $wall += microtime(true) - $wallStart;

    $keptArgs = 0;
    foreach ($class->getMethods() as $classMethod) {
        if (str_starts_with($classMethod->name->toString(), 'print') && count($classMethod->params) === 2) {
            ++$keptArgs;
        }
    }
}

unlink($sourceFilePath);

printf('methods: %d, repeats: %d, methods keeping the param: %d%s', METHODS, REPEAT, $keptArgs, PHP_EOL);
printf('CPU:  %.4f s  (%.3f ms/refactor)%s', $cpu, $cpu / REPEAT * 1000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
