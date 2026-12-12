<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveDeadLoopRector.
 *
 * The rule used to subscribe to loop nodes only. To check whether a loop variable is used later,
 * it now subscribes to all statement-aware nodes and walks their stmts, so it runs on more nodes.
 *
 * This bench parses a file of many methods with a mix of statements and ifs - once with empty loops,
 * once without - attaches scope (as the real run does), then drives refactor() over every node the rule subscribes
 * to via getNodeTypes() - so it measures the rule cost per file on both branches.
 *
 * Run on both branches to compare:
 *   php bench/remove_dead_loop_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use Rector\DeadCode\Rector\For_\RemoveDeadLoopRector;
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

$rector = $rectorConfig->make(RemoveDeadLoopRector::class);

/**
 * @param bool $withDeadLoops add empty loops - some removable, some with a variable used later
 */
$createSource = static function (bool $withDeadLoops): string {
    $deadLoops = $withDeadLoops ? <<<'PHP'

        for ($j = 0; $j < $count; ++$j) {
        }

        foreach ($values as $item) {
        }

        for ($k = 0; isset($text[$k]) && $text[$k] === ' '; ++$k) {
        }

        $trimmed = substr($text, $k);
PHP : <<<'PHP'

        $trimmed = trim($text);
PHP;

    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$values, string \$text)
    {
        \$count = count(\$values);
        \$result = [];

        if (\$count > 10) {
            foreach (\$values as \$value) {
                \$result[] = \$value * 2;
            }
        } else {
            \$result = array_reverse(\$values);
        }
{$deadLoops}

        try {
            \$result[] = strlen(\$trimmed);
        } catch (\\Throwable \$throwable) {
            return [];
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

foreach ([
    'with dead loops' => true,
    'without dead loops' => false,
] as $label => $withDeadLoops) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($withDeadLoops));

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

    $run = static function () use ($rector, $nodes): void {
        foreach ($nodes as $node) {
            // clone so the removal in one pass does not change stmts for the next repeat
            $rector->refactor(clone $node);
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

    printf('%s - methods: %d, repeats: %d, refactor() calls: %d%s', $label, METHODS, REPEAT, REPEAT * count($nodes), PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f ms/method)%s', $cpu, $cpu / (REPEAT * METHODS) * 1_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
