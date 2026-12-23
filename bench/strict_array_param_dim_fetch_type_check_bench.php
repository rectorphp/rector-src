<?php

declare(strict_types=1);

/**
 * Benchmark for StrictArrayParamDimFetchRector::refactor().
 *
 * Measures the cost of the extra checks on param use, on three groups of methods, all reading
 * the param in isset($param['key']) and $param['key']:
 * - plain - no other use: the type is added on both branches
 * - compared with null - $param === null before the dim fetch: the param is skipped now
 * - is_callable - is_callable($param) before the dim fetch: the param is skipped now
 *
 * Every ClassMethod node is passed to refactor(), so the same script runs on both branches. The
 * file is parsed again before each repeat, outside of timing, because the rule changes the nodes.
 *
 * Run on both branches to compare:
 *   php bench/strict_array_param_dim_fetch_type_check_bench.php
 *
 * Reports CPU time (user+sys), the best pass CPU and wall time; CPU is the reliable metric, the
 * best pass is the least sensitive to concurrent load, wall is noisy under it.
 */

use PhpParser\Node\Stmt\ClassMethod;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50;  // methods per group, each in own class
const STMTS = 10;    // statements per method body
const REPEAT = 20;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(StrictArrayParamDimFetchRector::class);

$createSource = static function (string $guard): string {
    $source = "<?php\n\nnamespace Bench;\n\n";

    // one class per method, scope resolution of many methods in one class grows faster than linear
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "final class SomeService{$i}\n{\n    public function run(\$data, \$count)\n    {\n";
        $source .= $guard;

        for ($j = 0; $j < STMTS; ++$j) {
            $source .= "        \$count = \$count + strlen((string) \$count) * {$j};\n";
        }

        $source .= "        return isset(\$data['name']) ? \$data['name'] . \$count : \$data['id'];\n    }\n}\n\n";
    }

    return $source;
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return ClassMethod[]
 */
$collectClassMethods = static function (string $source) use ($testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    return $betterNodeFinder->findInstanceOf($stmts, ClassMethod::class);
};

printf('methods per group: %d, statements per method: %d, repeats: %d%s', METHODS, STMTS, REPEAT, PHP_EOL);

foreach ([
    'plain' => $createSource(''),
    'compared with null' => $createSource("        if (\$data === null) {\n            return 'nothing';\n        }\n\n"),
    'is_callable' => $createSource("        if (is_callable(\$data)) {\n            return null;\n        }\n\n"),
] as $label => $source) {
    // warm up autoloading/reflection caches once, excluded from timing
    foreach ($collectClassMethods($source) as $classMethod) {
        $rector->refactor($classMethod);
    }

    $cpu = 0.0;
    $minPassCpu = PHP_FLOAT_MAX;
    $wall = 0.0;
    $totalCalls = 0;
    $changedNodes = 0;

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $classMethods = $collectClassMethods($source);

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($classMethods as $classMethod) {
            if ($rector->refactor($classMethod) !== null) {
                ++$changedNodes;
            }
        }

        $passCpu = $cpuSeconds() - $cpuStart;
        $cpu += $passCpu;
        $minPassCpu = min($minPassCpu, $passCpu);
        $wall += microtime(true) - $wallStart;
        $totalCalls += count($classMethods);
    }

    printf('%s%s', $label, PHP_EOL);
    printf('  methods per pass: %d, changed per pass: %d, refactor() calls: %d%s', $totalCalls / REPEAT, $changedNodes / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $cpu, $cpu / $totalCalls * 1_000_000, $cpu / REPEAT * 1000, PHP_EOL);
    printf('  best pass CPU: %.3f ms%s', $minPassCpu * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
