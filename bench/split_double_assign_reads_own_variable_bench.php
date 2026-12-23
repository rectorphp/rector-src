<?php

declare(strict_types=1);

/**
 * Benchmark for SplitDoubleAssignRector.
 *
 * The rule now checks if the assigned expr reads a variable that was just changed, e.g. $i = $copied = $i + 1,
 * and if a next variable reads a previous one, e.g. $last = $last->next = $item. This walks nodes of every double assign.
 *
 * This bench parses a file of many methods - once with double assigns, once without - attaches scope
 * (as the real run does), then drives refactor() over every node the rule subscribes to via getNodeTypes().
 *
 * Run on both branches to compare:
 *   php bench/split_double_assign_reads_own_variable_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\Expression;
use Rector\CodingStyle\Rector\Assign\SplitDoubleAssignRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 150; // methods in the parsed class
const REPEAT = 40;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(SplitDoubleAssignRector::class);

/**
 * @param bool $withDoubleAssigns add double assigns - pure values, values that read own variable, linked variables
 */
$createSource = static function (bool $withDoubleAssigns): string {
    $assigns = $withDoubleAssigns ? <<<'PHP'

        $one = $two = 1;
        $start = $end = $this->position + strlen($name);
        $position = $copied = $position + $length;
        $first = $second = $third = ($row['count'] ?? 0) * $length + $position;
        $last = $last->next = $item;
        $this->total = $count = $this->total + $length;
PHP : <<<'PHP'

        $one = 1;
        $start = $this->position + strlen($name);
        $position = $position + $length;
        $first = ($row['count'] ?? 0) * $length + $position;
        $last->next = $item;
        $this->total = $this->total + $length;
PHP;

    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private int \$position = 0;\n\n    private int \$total = 0;\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$row, string \$name, int \$position, int \$length, \\stdClass \$last, \\stdClass \$item)
    {
{$assigns}

        return [\$one ?? null, \$two ?? null, \$start, \$end ?? null, \$position, \$copied ?? null, \$first, \$last];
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

foreach ([
    'with double assigns' => true,
    'without double assigns' => false,
] as $label => $withDoubleAssigns) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($withDoubleAssigns));

    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    @unlink($sourceFilePath);

    /** @var Expression[] $nodes */
    $nodes = $betterNodeFinder->findInstanceOf($stmts, Expression::class);

    $run = static function () use ($rector, $nodes): int {
        $changedCount = 0;
        foreach ($nodes as $node) {
            // the rule creates new expressions and does not change the original node
            if ($rector->refactor($node) !== null) {
                ++$changedCount;
            }
        }

        return $changedCount;
    };

    // warm up autoloading/reflection caches once, excluded from timing
    $changedCount = $run();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run();
    }

    $cpu = $cpuSeconds() - $cpuStart;
    $wall = microtime(true) - $wallStart;

    printf('%s - methods: %d, repeats: %d, refactor() calls: %d, changed nodes: %d%s', $label, METHODS, REPEAT, REPEAT * count($nodes), $changedCount, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f ms/method)%s', $cpu, $cpu / (REPEAT * METHODS) * 1_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
