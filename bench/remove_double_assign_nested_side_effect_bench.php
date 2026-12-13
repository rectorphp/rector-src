<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveDoubleAssignRector.
 *
 * The rule now checks the whole assigned expr for side effect, not only its first level,
 * e.g. trim(fgets($file)) or a nested assign. This walks nested nodes of every double assign.
 *
 * This bench parses a file of many methods - once with double assigns, once without - attaches scope
 * (as the real run does), then drives refactor() over every node the rule subscribes to via getNodeTypes().
 *
 * Run on both branches to compare:
 *   php bench/remove_double_assign_nested_side_effect_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use Rector\DeadCode\Rector\Assign\RemoveDoubleAssignRector;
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

$rector = $rectorConfig->make(RemoveDoubleAssignRector::class);

/**
 * @param bool $withDoubleAssigns add double assigns - pure values and values with nested side effect
 */
$createSource = static function (bool $withDoubleAssigns): string {
    $assigns = $withDoubleAssigns ? <<<'PHP'

        $title = trim(strtolower($row['title'] . $name));
        $title = trim((string) $name);
        $date = $year = $month = null;
        $date = str_pad($row['date'], 6, '0', STR_PAD_LEFT);
        $line = trim(fgets($file));
        $line = trim(fgets($file));
        $this->eof = true;
        $this->eof = ! $chunk->isTimeout();
PHP : <<<'PHP'

        $title = trim((string) $name);
        $date = str_pad($row['date'], 6, '0', STR_PAD_LEFT);
        $line = trim(fgets($file));
        $this->eof = ! $chunk->isTimeout();
PHP;

    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private bool \$eof = false;\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$row, string \$name, \$file, \$chunk)
    {
{$assigns}

        if (\$date !== '000000') {
            \$year = substr(\$date, 0, 4);
            \$month = substr(\$date, 4, 2);
        }

        return [\$title, \$date, \$line, \$year ?? null, \$month ?? null];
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

    /** @var Node[] $nodes */
    $nodes = $betterNodeFinder->find(
        $stmts,
        static function (Node $node) use ($rector): bool {
            foreach ($rector->getNodeTypes() as $nodeType) {
                if ($node instanceof $nodeType) {
                    return true;
                }
            }

            return false;
        }
    );

    $run = static function () use ($rector, $nodes): int {
        $changedCount = 0;
        foreach ($nodes as $node) {
            // clone so the removal in one pass does not change stmts for the next repeat
            if ($rector->refactor(clone $node) instanceof Node) {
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
