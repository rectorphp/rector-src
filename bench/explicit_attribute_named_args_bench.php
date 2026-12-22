<?php

declare(strict_types=1);

/**
 * Benchmark for ExplicitAttributeNamedArgsRector::refactor().
 *
 * Measures the cost of the acceptsNamedArguments() guard on two groups of attributes:
 * - #[DataProvider('...')] - PHPUnit, constructor marked @no-named-arguments: now skipped early
 * - #[\Deprecated('...')] - accepts named arguments: names are applied, the guard is extra work
 *
 * Arg names are reset before each refactor() call, so every call takes the full path.
 *
 * Run on both branches to compare:
 *   php bench/explicit_attribute_named_args_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Attribute;
use Rector\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // methods per attribute group
const REPEAT = 200;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(ExplicitAttributeNamedArgsRector::class);

$source = "<?php\n\nnamespace Bench;\n\nuse PHPUnit\\Framework\\Attributes\\DataProvider;\n\nclass SomeTest\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    #[DataProvider('provideData{$i}')]\n    public function test{$i}()\n    {\n    }\n\n";
    $source .= "    #[\\Deprecated('use test{$i}() instead')]\n    public function old{$i}()\n    {\n    }\n\n";
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var Attribute[] $attributes */
$attributes = $betterNodeFinder->findInstanceOf($stmts, Attribute::class);

$groups = [
    'no-named-arguments (DataProvider)' => array_values(array_filter(
        $attributes,
        static fn (Attribute $attribute): bool => $attribute->name->toString() === 'PHPUnit\\Framework\\Attributes\\DataProvider'
    )),
    'named arguments (Deprecated)' => array_values(array_filter(
        $attributes,
        static fn (Attribute $attribute): bool => $attribute->name->toString() === 'Deprecated'
    )),
];

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function (array $groupAttributes) use ($rector): int {
    $namedArgs = 0;
    foreach ($groupAttributes as $attribute) {
        foreach ($attribute->args as $arg) {
            $arg->name = null;
        }

        $rector->refactor($attribute);

        foreach ($attribute->args as $arg) {
            if ($arg->name !== null) {
                ++$namedArgs;
            }
        }
    }

    return $namedArgs;
};

printf('methods per group: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);

foreach ($groups as $label => $groupAttributes) {
    // warm up autoloading/reflection caches once, excluded from timing
    $namedArgs = $run($groupAttributes);

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run($groupAttributes);
    }

    $cpu = $cpuSeconds() - $cpuStart;
    $wall = microtime(true) - $wallStart;

    $totalCalls = REPEAT * count($groupAttributes);

    printf('%s%s', $label, PHP_EOL);
    printf('  attributes: %d, named args per pass: %d, refactor() calls: %d%s', count($groupAttributes), $namedArgs, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}

unlink($sourceFilePath);
