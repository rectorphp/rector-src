<?php

declare(strict_types=1);

/**
 * Benchmark for refreshing the scope of stmts a rule returns in place of one node.
 *
 * When a rule returns several stmts, e.g. RemoveAlwaysElseRector pulling stmts out of an else,
 * RectorRunner refreshes their scope. Before, each stmt was processed by PHPStan on its own, starting
 * from the scope of the original node, so a stmt did not see what the previous ones assigned. Now the
 * stmts are processed in one go, so the scope flows from one to the next. The stmts that were only moved
 * keep the scope they have, when the stmts before them leave the same scope as before the move.
 *
 * This bench parses a file of many methods, each with an else of several stmts, attaches scope, then
 * runs RemoveAlwaysElseRector on each if with RectorRunner::run() - the same path on both branches.
 * The file is parsed again before every repeat, so the rule always gets nodes no one changed yet.
 *
 * Run on both branches to compare:
 *   php bench/refresh_scope_of_replaced_stmts_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\If_;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\EarlyReturn\Rector\If_\RemoveAlwaysElseRector;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Rector\RectorRunner;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50;   // methods in the parsed file
const LOOPS = 2;      // loops in each else, each one reading what the former stmts assign
const REPEAT = 10;    // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var RectorRunner $rectorRunner */
$rectorRunner = $rectorConfig->make(RectorRunner::class);

/** @var RemoveAlwaysElseRector $removeAlwaysElseRector */
$removeAlwaysElseRector = $rectorConfig->make(RemoveAlwaysElseRector::class);

$source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nfinal class SomeService\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function method{$i}(array \$items): mixed\n    {\n";
    $source .= "        if (\$items === []) {\n            return null;\n        } else {\n";
    $source .= "            \$last = null;\n";
    for ($j = 0; $j < LOOPS; ++$j) {
        $source .= "            \$count{$j} = count(\$items);\n";
        $source .= "            foreach (\$items as \$item{$j}) {\n";
        $source .= "                if (\$last !== null) {\n                    \$this->log(\$last, \$count{$j});\n                }\n\n";
        $source .= "                \$last = \$item{$j};\n            }\n";
    }

    $source .= "            return \$last;\n        }\n    }\n\n";
}

$source .= "    private function log(mixed \$value, int \$count): void\n    {\n    }\n";
$source .= "}\n";

$sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
file_put_contents($sourceFilePath, $source);

/** @return If_[] */
$parseIfs = static function () use ($testingParser, $betterNodeFinder, $sourceFilePath): array {
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    return array_values(array_filter(
        $betterNodeFinder->findInstanceOf($stmts, If_::class),
        static fn (If_ $if): bool => $if->else !== null
    ));
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/** @param If_[] $ifs */
$run = static function (array $ifs) use ($rectorRunner, $removeAlwaysElseRector): void {
    foreach ($ifs as $if) {
        if (! is_array($rectorRunner->run($removeAlwaysElseRector, $if))) {
            fwrite(STDERR, 'The rule did not return stmts, bench would not hit the refresh path' . PHP_EOL);
            exit(1);
        }
    }
};

// warm up autoloading/reflection caches once, excluded from timing
$run($parseIfs());

$cpu = 0.0;
$wall = 0.0;
$totalCalls = 0;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    // parsing is not measured
    $ifs = $parseIfs();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    $run($ifs);

    $cpu += $cpuSeconds() - $cpuStart;
    $wall += microtime(true) - $wallStart;
    $totalCalls += count($ifs);
}

unlink($sourceFilePath);

printf('methods: %d, loops/else: %d, repeats: %d, refresh calls: %d%s', METHODS, LOOPS, REPEAT, $totalCalls, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
