<?php

declare(strict_types=1);

/**
 * Benchmark for AddParamTypeFromPropertyTypeRector::refactor().
 *
 * Measures the cost of comparing the param default with the property type on three groups:
 * - same type - the default matches the property type, the param type is added
 * - different type - the default does not match the property type, skipped
 * - no property - the param has a default, but is not assigned to any property
 *
 * The file is parsed again before each repeat, outside of timing, because the rule adds types.
 *
 * Run on both branches to compare:
 *   php bench/add_param_type_from_property_default_bench.php
 *
 * Reports CPU time (user+sys), as wall time is noisy under concurrent load.
 */

use PhpParser\Node\Stmt\ClassMethod;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50; // methods per group
const REPEAT = 40;  // outer repeats over each group

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(AddParamTypeFromPropertyTypeRector::class);

$groups = [
    'same type' => ['[]', '$this->options = $value;'],
    'different type' => ['false', '$this->options = $value;'],
    'no property' => ['[]', 'return $value;'],
];

// one file for all groups, as reflection only sees the first parsed file
$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private array \$options;\n\n";
foreach (array_values($groups) as $group => [$default, $body]) {
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function run{$group}_{$i}(\$value = {$default})\n    {\n        {$body}\n    }\n\n";
    }
}

$source .= "}\n";

$sourceFilePath = sys_get_temp_dir() . '/bench_add_param_type_from_property_default_' . getmypid() . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return ClassMethod[][]
 */
$collectClassMethods = static function () use ($sourceFilePath, $testingParser, $betterNodeFinder): array {
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    return array_chunk($betterNodeFinder->findInstanceOf($stmts, ClassMethod::class), METHODS);
};

// warm up autoloading/reflection caches once, excluded from timing
foreach (array_merge(...$collectClassMethods()) as $classMethod) {
    $rector->refactor($classMethod);
}

$cpu = array_fill(0, count($groups), 0.0);
$changed = array_fill(0, count($groups), 0);

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    foreach ($collectClassMethods() as $group => $classMethods) {
        $cpuStart = $cpuSeconds();

        foreach ($classMethods as $classMethod) {
            if ($rector->refactor($classMethod) !== null) {
                ++$changed[$group];
            }
        }

        $cpu[$group] += $cpuSeconds() - $cpuStart;
    }
}

unlink($sourceFilePath);

$totalCalls = REPEAT * METHODS;
printf('methods per group: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);
foreach (array_keys($groups) as $group => $label) {
    printf(
        '%-15s changed per pass: %d, CPU: %.4f s (%.3f us/call)%s',
        $label,
        $changed[$group] / REPEAT,
        $cpu[$group],
        $cpu[$group] / $totalCalls * 1_000_000,
        PHP_EOL
    );
}
