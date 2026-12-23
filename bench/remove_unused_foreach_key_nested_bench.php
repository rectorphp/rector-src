<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveUnusedForeachKeyRector on loops nested in blocks.
 *
 * To keep a foreach key used after the block the loop is in, the rule needs the parents of the block.
 * It either looks them up in the file AST, or subscribes to the scope nodes and walks their stmts with parents at hand.
 *
 * This bench parses a class of many methods, each with foreach loops nested in ifs and loops,
 * attaches scope (as the real run does), then drives refactor() over every node the rule subscribes to
 * via getNodeTypes(), on a fresh deep clone of the stmts per repeat - so it measures the rule cost per file on both branches.
 *
 * Run on both branches to compare:
 *   php bench/remove_unused_foreach_key_nested_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\CloningVisitor;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\DeadCode\Rector\Foreach_\RemoveUnusedForeachKeyRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\ValueObject\Application\File;

require __DIR__ . '/../vendor/autoload.php';

const METHOD_COUNTS = [10, 50]; // methods in the parsed class
const REPEAT = 50;              // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var CurrentFileProvider $currentFileProvider */
$currentFileProvider = $rectorConfig->make(CurrentFileProvider::class);

$rector = $rectorConfig->make(RemoveUnusedForeachKeyRector::class);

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

        foreach (\$items as \$row) {
            foreach (\$row as \$position => \$cell) {
                \$result[] = \$cell;
            }

            \$result[] = count(\$row);
            \$result[] = array_sum(\$row);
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

$cloningNodeTraverser = new NodeTraverser(new CloningVisitor());

foreach (METHOD_COUNTS as $methods) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($methods));

    // also sets the current file, as the real run does
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    @unlink($sourceFilePath);

    $file = $currentFileProvider->getFile();
    if (! $file instanceof File) {
        throw new RuntimeException('Current file is missing');
    }

    $cpu = 0.0;
    $wall = 0.0;
    $refactorCalls = 0;

    // first round warms up autoloading/reflection caches, excluded from timing
    for ($repeat = 0; $repeat <= REPEAT; ++$repeat) {
        // fresh copy, as the rule removes the keys
        $clonedStmts = $cloningNodeTraverser->traverse($stmts);
        $file->changeNewStmts($clonedStmts);

        /** @var Node[] $nodes */
        $nodes = $betterNodeFinder->find(
            $clonedStmts,
            static function (Node $node) use ($rector): bool {
                foreach ($rector->getNodeTypes() as $nodeType) {
                    if ($node instanceof $nodeType) {
                        return true;
                    }
                }

                return false;
            }
        );

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($nodes as $node) {
            $rector->refactor($node);
        }

        if ($repeat === 0) {
            continue;
        }

        $cpu += $cpuSeconds() - $cpuStart;
        $wall += microtime(true) - $wallStart;
        $refactorCalls += count($nodes);
    }

    // same result on both branches, or the change is not only about speed
    $keptKeyCount = count($betterNodeFinder->find(
        $clonedStmts,
        static fn (Node $node): bool => $node instanceof Foreach_ && $node->keyVar instanceof Node
    ));

    printf('methods: %d, repeats: %d, refactor() calls: %d, kept keys: %d%s', $methods, REPEAT, $refactorCalls, $keptKeyCount, PHP_EOL);
    printf('  CPU:  %.4f s  (%.2f us/method)%s', $cpu, $cpu / (REPEAT * $methods) * 1_000_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
