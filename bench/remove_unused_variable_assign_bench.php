<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveUnusedVariableAssignRector.
 *
 * The rule now also walks the assigned value of every unused assign, to keep side effects
 * like nested assign, ++, yield or throw. This adds one scoped node search per unused assign.
 *
 * This bench parses a file of many methods - once with unused assigns, once without - attaches scope
 * (as the real run does), then drives refactor() over every node the rule subscribes to via getNodeTypes().
 *
 * Run on both branches to compare:
 *   php bench/remove_unused_variable_assign_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use Rector\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector;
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

$rector = $rectorConfig->make(RemoveUnusedVariableAssignRector::class);

/**
 * @param bool $withUnusedAssigns add unused assigns - plain values and values with side effects
 */
$createSource = static function (bool $withUnusedAssigns): string {
    $unusedAssigns = $withUnusedAssigns ? <<<'PHP'

        $unusedPlain = $count * 2 + strlen($text) - 1;
        $unusedArray = ['first' => $count, 'second' => [$text, $count + 1]];
        $unusedNested = $total = 0;
        $unusedIncrement = $this->counter++;
        $unusedProperty = $this->current = $text;
PHP : '';

    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private int \$counter = 0;\n\n    private ?string \$current = null;\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$values, string \$text)
    {
        \$count = count(\$values);
        \$total = 0;
        \$result = [];
{$unusedAssigns}

        foreach (\$values as \$value) {
            \$total += \$value;
            \$result[] = \$value * 2;
        }

        if (\$count > 10) {
            \$result = array_reverse(\$result);
        }

        return [\$result, \$total, \$text];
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
    'with unused assigns' => true,
    'without unused assigns' => false,
] as $label => $withUnusedAssigns) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($withUnusedAssigns));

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
