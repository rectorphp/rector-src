<?php

declare(strict_types=1);

/**
 * Benchmark for StmtsManipulator::isVariableUsedInNextStmt().
 *
 * When a loop is nested in a block and its variable is not used in the next stmts,
 * the method now looks up the parent blocks to check the stmts after them.
 * This lookup walks the file AST, so its cost grows with the file size.
 *
 * This bench parses a class of many methods, each with loops nested in ifs and loops,
 * then calls isVariableUsedInNextStmt() for every nested loop with a variable that is not used later -
 * the common case, e.g. an unused foreach key - so the parent lookup runs every time.
 *
 * Run on both branches to compare:
 *   php bench/stmts_manipulator_variable_used_after_block_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeManipulator\StmtsManipulator;
use Rector\PhpParser\Enum\NodeGroup;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const REPEAT = 20; // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var StmtsManipulator $stmtsManipulator */
$stmtsManipulator = $rectorConfig->make(StmtsManipulator::class);

$createSource = static function (int $methods): string {
    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
    for ($i = 0; $i < $methods; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$items, bool \$print)
    {
        \$result = [];
        if (\$print) {
            foreach (\$items as \$key => \$item) {
                echo \$item;
            }

            \$result[] = count(\$items);
        }

        foreach (\$items as \$group) {
            if (\$group !== []) {
                foreach (\$group as \$index => \$value) {
                    \$result[] = \$value * 2;
                }
            }
        }

        return \$result;
    }


PHP;
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

foreach ([10, 100, 300] as $methods) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($methods));

    // also sets the current file, as the real run does
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    @unlink($sourceFilePath);

    /** @var array<array{Node, int}> $calls */
    $calls = [];
    foreach ($betterNodeFinder->find($stmts, NodeGroup::isStmtAwareNode(...)) as $stmtsAware) {
        foreach ($stmtsAware->stmts ?? [] as $key => $stmt) {
            if ($stmt instanceof Foreach_ || $stmt instanceof For_) {
                $calls[] = [$stmtsAware, $key];
            }
        }
    }

    $run = static function () use ($stmtsManipulator, $calls): void {
        foreach ($calls as [$stmtsAware, $key]) {
            $stmtsManipulator->isVariableUsedInNextStmt($stmtsAware, $key + 1, 'unusedVariable');
        }
    };

    // warm up autoloading/reflection caches once, excluded from timing
    $run();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run();
    }

    $cpu = $cpuSeconds() - $cpuStart;
    $wall = microtime(true) - $wallStart;

    printf('methods: %d, repeats: %d, calls: %d%s', $methods, REPEAT, REPEAT * count($calls), PHP_EOL);
    printf('  CPU:  %.4f s  (%.2f us/call)%s', $cpu, $cpu / (REPEAT * count($calls)) * 1_000_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
