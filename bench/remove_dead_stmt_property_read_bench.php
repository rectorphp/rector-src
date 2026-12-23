<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveDeadStmtRector::refactor().
 *
 * Measures the cost of checking a standalone read of a declared property on two groups of code:
 * - plain class - no __get(), the read is removed
 * - lazy class - has __get(), the read is kept, as an unset property calls __get()
 *
 * Both classes live in one file, as reflection only sees the first parsed file. Every Expression
 * node is passed to refactor(), so the same script runs on both branches. The file is parsed again
 * before each repeat, outside of timing, because the rule removes nodes.
 *
 * Run on both branches to compare:
 *   php bench/remove_dead_stmt_property_read_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Expression;
use Rector\DeadCode\Rector\Expression\RemoveDeadStmtRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // methods per group
const REPEAT = 100;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveDeadStmtRector::class);

$createClass = static function (string $className, string $extraMethod): string {
    $source = "final class {$className}\n{\n    public ?array \$groups = null;\n\n";
    $source .= $extraMethod;
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function run{$i}(\$logger)\n    {\n";
        $source .= "        \$this->groups;\n";
        $source .= "        \$logger->info('step {$i}');\n";
        $source .= "        \$value = \$this->groups;\n";
        $source .= "    }\n\n";
    }

    return $source . "}\n\n";
};

$source = "<?php\n\nnamespace Bench;\n\n";
$source .= $createClass('PlainClass', '');
$source .= $createClass(
    'LazyClass',
    "    public function __get(string \$name)\n    {\n        return \$this->groups = ['Default'];\n    }\n\n"
);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return array<string, Expression[]>
 */
$collectNodes = static function () use ($source, $testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    /** @var Stmt[] $stmts */
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    $nodesByClass = [];
    foreach ($betterNodeFinder->findInstanceOf($stmts, Class_::class) as $class) {
        $nodesByClass[(string) $class->name] = $betterNodeFinder->findInstanceOf($class->stmts, Expression::class);
    }

    return $nodesByClass;
};

printf('methods per group: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);

// warm up autoloading/reflection caches once, excluded from timing
foreach ($collectNodes() as $nodes) {
    foreach ($nodes as $node) {
        $rector->refactor($node);
    }
}

$groups = [
    'plain class' => 'PlainClass',
    'lazy class' => 'LazyClass',
];

$stats = array_fill_keys(array_keys($groups), [
    'cpu' => 0.0,
    'wall' => 0.0,
    'calls' => 0,
    'changed' => 0,
]);

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $nodesByClass = $collectNodes();

    foreach ($groups as $label => $className) {
        $nodes = $nodesByClass[$className];

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($nodes as $node) {
            if ($rector->refactor($node) !== null) {
                ++$stats[$label]['changed'];
            }
        }

        $stats[$label]['cpu'] += $cpuSeconds() - $cpuStart;
        $stats[$label]['wall'] += microtime(true) - $wallStart;
        $stats[$label]['calls'] += count($nodes);
    }
}

foreach ($stats as $label => $stat) {
    printf('%s%s', $label, PHP_EOL);
    printf('  nodes per pass: %d, changed per pass: %d, refactor() calls: %d%s', $stat['calls'] / REPEAT, $stat['changed'] / REPEAT, $stat['calls'], PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $stat['cpu'], $stat['cpu'] / $stat['calls'] * 1_000_000, $stat['cpu'] / REPEAT * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $stat['wall'], PHP_EOL);
}
