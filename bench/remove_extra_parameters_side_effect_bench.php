<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveExtraParametersRector.
 *
 * The rule now walks every extra arg before removing it, to keep args with side effect
 * like array_shift(), ++ or an assign. This adds one node search per extra arg.
 *
 * This bench parses a file of many methods - once with calls with extra args, once without - attaches scope
 * (as the real run does), then drives refactor() over every node the rule subscribes to via getNodeTypes().
 *
 * Run on both branches to compare:
 *   php bench/remove_extra_parameters_side_effect_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php71\Rector\FuncCall\RemoveExtraParametersRector;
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

$rector = $rectorConfig->make(RemoveExtraParametersRector::class);

/**
 * @param bool $withExtraArgs add calls with extra args - plain values and values with side effect
 */
$createSource = static function (bool $withExtraArgs): string {
    $calls = $withExtraArgs ? <<<'PHP'

        $this->parseLine($text, $count * 2 + strlen($text), ['first' => $count, 'second' => [$text]]);
        $this->parseLine($text, array_shift($values));
        $this->parseLine($text, $this->position++);
        $this->parseLine($text, $last = end($values));
        strlen($text, $count);
PHP : <<<'PHP'

        $this->parseLine($text);
        $this->parseLine($text);
        $this->parseLine($text);
        $this->parseLine($text);
        strlen($text);
PHP;

    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private int \$position = 0;\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<PHP
    public function run{$i}(array \$values, string \$text)
    {
        \$count = count(\$values);
{$calls}

        return \$count;
    }


PHP;
    }

    return $source . <<<'PHP'
    private function parseLine(string $line)
    {
        return $line;
    }
}

PHP;
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

foreach ([
    'with extra args' => true,
    'without extra args' => false,
] as $label => $withExtraArgs) {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($withExtraArgs));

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
            // clone so the arg removal in one pass does not change the call for the next repeat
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

    printf('%s - methods: %d, repeats: %d, refactor() calls: %d, changed calls: %d%s', $label, METHODS, REPEAT, REPEAT * count($nodes), $changedCount, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f ms/method)%s', $cpu, $cpu / (REPEAT * METHODS) * 1_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
