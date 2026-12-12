<?php

declare(strict_types=1);

/**
 * Benchmark for SimplifyIfElseWithSameContentRector condition side-effect check.
 *
 * Once all branches have the same content, the if and elseif conditions are checked for a side effect,
 * as they would not run anymore. This bench measures the cost of that check on ifs with a pure
 * condition, a method call, an increment, a side-effect elseif, and ifs with different content.
 *
 * The rule returns the if stmts without changing the if itself, so the same nodes are refactored
 * on every repeat.
 *
 * Run on both branches to compare:
 *   php bench/simplify_if_else_with_same_content_side_effect_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy
 * under concurrent load.
 */

use PhpParser\Node\Stmt\If_;
use Rector\DeadCode\Rector\If_\SimplifyIfElseWithSameContentRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // methods with one if/else each
const REPEAT = 200;  // outer repeats over all ifs

$rectorConfig = new LazyContainerFactory()->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(SimplifyIfElseWithSameContentRector::class);

$ifs = [
    // same content, pure condition
    "        if (strlen(\$name) > 5 && \$count === 1) {\n            return 'ok';\n        } else {\n            return 'ok';\n        }\n",
    // same content, method call condition
    "        if (\$this->save()) {\n            return 'ok';\n        } else {\n            return 'ok';\n        }\n",
    // same content, increment condition
    "        if (++\$this->attempts > 3) {\n            return 'ok';\n        } else {\n            return 'ok';\n        }\n",
    // same content, side-effect elseif
    "        if (\$count === 1) {\n            return 'ok';\n        } elseif (\$this->save()) {\n            return 'ok';\n        } else {\n            return 'ok';\n        }\n",
    // different content, the most common case
    "        if (\$this->save()) {\n            return 'ok';\n        } else {\n            return 'fail';\n        }\n",
];

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private int \$attempts = 0;\n\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function run{$i}(string \$name, int \$count)\n    {\n";
    $source .= $ifs[$i % count($ifs)];
    $source .= "    }\n\n";
}

$source .= "    private function save(): bool\n    {\n        return file_put_contents('data.txt', 'content') !== false;\n    }\n}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var If_[] $ifNodes */
$ifNodes = $betterNodeFinder->findInstanceOf($stmts, If_::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$changedIfs = 0;
$run = static function () use ($rector, $ifNodes, &$changedIfs): void {
    $changedIfs = 0;
    foreach ($ifNodes as $ifNode) {
        if ($rector->refactor($ifNode) !== null) {
            ++$changedIfs;
        }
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

unlink($sourceFilePath);

$totalCalls = REPEAT * count($ifNodes);

printf('ifs: %d, repeats: %d, changed ifs: %d, refactor() calls: %d%s', count($ifNodes), REPEAT, $changedIfs, $totalCalls, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
