<?php

declare(strict_types=1);

/**
 * Benchmark for StringClassNameToClassConstantRector::refactor().
 *
 * Measures the cost of looking for class names inside test messages on two groups of code:
 * - plain code - method calls, attributes and classes with strings, but no test messages: extra
 *   node types to visit, each skipped early
 * - test code - expectExceptionMessage(), #[TestWith] and data providers naming classes: the new work
 *
 * Every node of the types the rule subscribes to is passed to refactor(), so the same script runs
 * on both branches. The file is parsed again before each repeat, outside of timing, because the rule
 * changes the nodes.
 *
 * Run on both branches to compare:
 *   php bench/string_class_name_in_test_messages_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use PhpParser\Node\Stmt;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php55\Rector\String_\StringClassNameToClassConstantRector;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // methods per group
const REPEAT = 200;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(StringClassNameToClassConstantRector::class);
$rector->configure([]);

$plainSource = "<?php\n\nnamespace Bench;\n\nfinal class SomeService\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $plainSource .= "    #[\\Deprecated('use run{$i}() instead')]\n";
    $plainSource .= "    public function old{$i}(\$logger)\n    {\n";
    $plainSource .= "        \$logger->info('Rector\\Rector\\AbstractRector failed in step {$i}');\n";
    $plainSource .= "        \$this->process('item {$i}', 'value');\n";
    $plainSource .= "        self::create('Rector\\Rector\\AbstractRector');\n";
    $plainSource .= "    }\n\n";
}

$plainSource .= "}\n";

$testSource = "<?php\n\nnamespace Bench;\n\nuse PHPUnit\\Framework\\Attributes\\DataProvider;\nuse PHPUnit\\Framework\\Attributes\\TestWith;\nuse PHPUnit\\Framework\\TestCase;\n\nfinal class SomeTest extends TestCase\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $testSource .= "    #[TestWith(['value', 'Rector\\Rector\\AbstractRector failed in step {$i}'])]\n";
    $testSource .= "    #[DataProvider('provideData{$i}')]\n";
    $testSource .= "    public function test{$i}(string \$value, string \$message)\n    {\n";
    $testSource .= "        \$this->expectExceptionMessage('The \"Rector\\Rector\\AbstractRector::refactor()\" method failed in step {$i}');\n";
    $testSource .= "        \$this->assertSame('value', \$value);\n";
    $testSource .= "    }\n\n";
    $testSource .= "    public static function provideData{$i}(): \\Iterator\n    {\n";
    $testSource .= "        yield ['Is Rector\\Rector\\AbstractRector in step {$i}'];\n";
    $testSource .= "    }\n\n";
}

$testSource .= "}\n";

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return Node[]
 */
$collectNodes = static function (string $source) use ($testingParser, $betterNodeFinder, $rector): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    /** @var Stmt[] $stmts */
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    return $betterNodeFinder->find($stmts, static function (Node $node) use ($rector): bool {
        foreach ($rector->getNodeTypes() as $nodeType) {
            if ($node instanceof $nodeType) {
                return true;
            }
        }

        return false;
    });
};

printf('methods per group: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);

foreach ([
    'plain code' => $plainSource,
    'test code' => $testSource,
] as $label => $source) {
    // warm up autoloading/reflection caches once, excluded from timing
    foreach ($collectNodes($source) as $node) {
        $rector->refactor($node);
    }

    $cpu = 0.0;
    $wall = 0.0;
    $totalCalls = 0;
    $changedNodes = 0;

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $nodes = $collectNodes($source);

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($nodes as $node) {
            if ($rector->refactor($node) !== null) {
                ++$changedNodes;
            }
        }

        $cpu += $cpuSeconds() - $cpuStart;
        $wall += microtime(true) - $wallStart;
        $totalCalls += count($nodes);
    }

    printf('%s%s', $label, PHP_EOL);
    printf('  nodes per pass: %d, changed per pass: %d, refactor() calls: %d%s', $totalCalls / REPEAT, $changedNodes / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $cpu, $cpu / $totalCalls * 1_000_000, $cpu / REPEAT * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
