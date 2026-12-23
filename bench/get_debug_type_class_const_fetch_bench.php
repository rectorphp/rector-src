<?php

declare(strict_types=1);

/**
 * Benchmark for GetDebugTypeRector::refactor().
 *
 * Measures the cost of matching an is_object() ternary on three groups:
 * - get_class + gettype - is_object($v) ? get_class($v) : gettype($v): changed on both branches
 * - ::class + gettype - is_object($v) ? $v::class : gettype($v): changed on both branches
 * - ::class + other - is_object($v) ? $v::class : ltrim($v, '\\'): changed before, skipped now
 *
 * Every Ternary node is passed to refactor(), so the same script runs on both branches. The rule
 * returns a new node and does not change the ternary, so the file is parsed once per group.
 *
 * Run on both branches to compare:
 *   php bench/get_debug_type_class_const_fetch_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Expr\Ternary;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php80\Rector\Ternary\GetDebugTypeRector;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const TERNARIES = 500; // ternaries per group
const REPEAT = 200;    // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(GetDebugTypeRector::class);

$createSource = static function (string $ternaryTemplate): string {
    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeService\n{\n";

    for ($i = 0; $i < TERNARIES; ++$i) {
        $source .= "    public function run{$i}(string|object \$value)\n    {\n";
        $source .= '        return ' . $ternaryTemplate . ";\n    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return Ternary[]
 */
$collectTernaries = static function (string $source) use ($testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    return $betterNodeFinder->findInstanceOf($stmts, Ternary::class);
};

printf('ternaries per group: %d, repeats: %d%s', TERNARIES, REPEAT, PHP_EOL);

foreach ([
    'get_class + gettype' => 'is_object($value) ? get_class($value) : gettype($value)',
    '::class + gettype' => 'is_object($value) ? $value::class : gettype($value)',
    '::class + other' => "is_object(\$value) ? \$value::class : ltrim(\$value, '\\\\')",
] as $label => $ternaryTemplate) {
    $ternaries = $collectTernaries($createSource($ternaryTemplate));

    // warm up autoloading/reflection caches once, excluded from timing
    foreach ($ternaries as $ternary) {
        $rector->refactor($ternary);
    }

    $changedNodes = 0;
    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        foreach ($ternaries as $ternary) {
            if ($rector->refactor($ternary) !== null) {
                ++$changedNodes;
            }
        }
    }

    $cpu = $cpuSeconds() - $cpuStart;
    $wall = microtime(true) - $wallStart;
    $totalCalls = count($ternaries) * REPEAT;

    printf('%s%s', $label, PHP_EOL);
    printf('  ternaries per pass: %d, changed per pass: %d, refactor() calls: %d%s', count($ternaries), $changedNodes / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
