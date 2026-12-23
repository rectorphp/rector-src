<?php

declare(strict_types=1);

/**
 * Benchmark for StringClassNameToClassConstantRector::refactor().
 *
 * Measures the cost of the class name case check on two groups of strings:
 * - correct case - 'Rector\Rector\AbstractRector', changed to ::class, now with one more class lookup
 * - incorrect case - 'Rector\Rector\abstractRector', skipped now, changed to a wrongly cased ::class before
 *
 * Every String_ node is passed to refactor(), so the same script runs on both branches. The file is
 * parsed again before each repeat, outside of timing, because the rule changes the nodes.
 *
 * Run on both branches to compare:
 *   php bench/string_class_name_incorrect_case_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php55\Rector\String_\StringClassNameToClassConstantRector;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const STRINGS = 100; // strings per group
const REPEAT = 200;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(StringClassNameToClassConstantRector::class);
$rector->configure([]);

$createSource = static function (string $className): string {
    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeService\n{\n";
    for ($i = 0; $i < STRINGS; ++$i) {
        $source .= "    public function run{$i}()\n    {\n";
        $source .= "        return '{$className}';\n";
        $source .= "    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return String_[]
 */
$collectStrings = static function (string $source) use ($testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    /** @var Stmt[] $stmts */
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    return $betterNodeFinder->findInstanceOf($stmts, String_::class);
};

printf('strings per group: %d, repeats: %d%s', STRINGS, REPEAT, PHP_EOL);

foreach ([
    'correct case' => $createSource('Rector\\Rector\\AbstractRector'),
    'incorrect case' => $createSource('Rector\\Rector\\abstractRector'),
] as $label => $source) {
    // warm up autoloading/reflection caches once, excluded from timing
    foreach ($collectStrings($source) as $string) {
        $rector->refactor($string);
    }

    $cpu = 0.0;
    $wall = 0.0;
    $totalCalls = 0;
    $changedNodes = 0;

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $strings = $collectStrings($source);

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($strings as $string) {
            if ($rector->refactor($string) !== null) {
                ++$changedNodes;
            }
        }

        $cpu += $cpuSeconds() - $cpuStart;
        $wall += microtime(true) - $wallStart;
        $totalCalls += count($strings);
    }

    printf('%s%s', $label, PHP_EOL);
    printf('  nodes per pass: %d, changed per pass: %d, refactor() calls: %d%s', $totalCalls / REPEAT, $changedNodes / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $cpu, $cpu / $totalCalls * 1_000_000, $cpu / REPEAT * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
