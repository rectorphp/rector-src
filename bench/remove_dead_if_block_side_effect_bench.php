<?php

declare(strict_types=1);

/**
 * Benchmark for the side effect check of the condition in RemoveDeadIfBlockRector.
 *
 * Before an empty if is removed, its condition is also searched for a nested change of a variable,
 * e.g. an assign or ++. This adds one more search of the condition, but only for an if without any stmts.
 *
 * This bench runs the rule on 3 kinds of if: one with stmts, that is skipped before the check, an empty one
 * without any side effect, that is removed, and an empty one that changes a variable, that is kept.
 * The rule does not change any of these nodes, so they are parsed only once.
 *
 * Run on both branches to compare:
 *   php bench/remove_dead_if_block_side_effect_bench.php
 *
 * Reports CPU time (user+sys); wall is noisy under concurrent load.
 */

use PhpParser\Node\Stmt\If_;
use PhpParser\NodeVisitor;
use Rector\DeadCode\Rector\If_\RemoveDeadIfBlockRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50;  // methods in each parsed file, one if in each
const REPEAT = 200;  // outer repeats over the whole set

const IFS_BY_KIND = [
    'with stmts' => 'if ($value && count($items) > 2) { echo 1; }',
    'empty, no side effect' => 'if ($value && count($items) > 2 && isset($items[1])) { }',
    'empty, changes variable' => 'if ($value && count($items) > 2 && ($first = $items[1])) { }',
];

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var RemoveDeadIfBlockRector $removeDeadIfBlockRector */
$removeDeadIfBlockRector = $rectorConfig->make(RemoveDeadIfBlockRector::class);

$createSource = static function (string $if): string {
    $source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function method{$i}(bool \$value, array \$items): void\n    {\n        {$if}\n    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @param If_[] $ifs
 * @return int count of removed ifs
 */
$run = static function (array $ifs) use ($removeDeadIfBlockRector): int {
    $removedCount = 0;
    foreach ($ifs as $if) {
        if ($removeDeadIfBlockRector->refactor($if) === NodeVisitor::REMOVE_NODE) {
            ++$removedCount;
        }
    }

    return $removedCount;
};

printf('ifs: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);

foreach (IFS_BY_KIND as $kind => $if) {
    $sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($if));

    // parsing is not measured
    $ifs = $betterNodeFinder->findInstanceOf(
        $testingParser->parseFileToDecoratedNodes($sourceFilePath),
        If_::class
    );

    unlink($sourceFilePath);

    // warm up autoloading/reflection caches once, excluded from timing
    $removedCount = $run($ifs);

    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run($ifs);
    }

    $cpu = $cpuSeconds() - $cpuStart;

    printf(
        '%-24s %.4f s CPU  (%.2f us/if, removed %d of %d)%s',
        $kind . ':',
        $cpu,
        $cpu / (count($ifs) * REPEAT) * 1_000_000,
        $removedCount,
        count($ifs),
        PHP_EOL
    );
}
