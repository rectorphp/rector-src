<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveUnusedPrivatePropertyRector::refactor().
 *
 * Measures the cost of checking whether a write-only property assign is the only use of a constructor
 * param, on two groups of classes:
 * - only use - the param is used only in the property assign: the property stays now
 * - used elsewhere - the param also goes to parent::__construct(): the property is still removed
 *
 * Every Class_ node is passed to refactor(), so the same script runs on both branches. The file is
 * parsed again before each repeat, outside of timing, because the rule changes the nodes.
 *
 * Run on both branches to compare:
 *   php bench/remove_unused_private_property_constructor_param_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use Rector\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 100; // classes per group
const PARAMS = 5;    // constructor params, each assigned to a write-only private property
const REPEAT = 20;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveUnusedPrivatePropertyRector::class);

$createSource = static function (bool $isUsedElsewhere): string {
    $source = "<?php\n\nnamespace Bench;\n\nclass ParentService\n{\n    public function __construct(...\$values)\n    {\n    }\n}\n\n";

    for ($i = 0; $i < CLASSES; ++$i) {
        $source .= "final class SomeService{$i} extends ParentService\n{\n";
        for ($j = 0; $j < PARAMS; ++$j) {
            $source .= "    private \$value{$j};\n";
        }

        $params = [];
        for ($j = 0; $j < PARAMS; ++$j) {
            $params[] = "\$value{$j}";
        }

        $source .= "\n    public function __construct(" . implode(', ', $params) . ")\n    {\n";
        if ($isUsedElsewhere) {
            $source .= '        parent::__construct(' . implode(', ', $params) . ");\n";
        }

        for ($j = 0; $j < PARAMS; ++$j) {
            $source .= "        \$this->value{$j} = \$value{$j};\n";
        }

        $source .= "    }\n\n    public function run()\n    {\n        return {$i};\n    }\n}\n\n";
    }

    return $source;
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return Class_[]
 */
$collectClasses = static function (string $source) use ($testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    unlink($sourceFilePath);

    return $betterNodeFinder->findInstanceOf($stmts, Class_::class);
};

printf('classes per group: %d, params per class: %d, repeats: %d%s', CLASSES, PARAMS, REPEAT, PHP_EOL);

foreach ([
    'only use' => $createSource(false),
    'used elsewhere' => $createSource(true),
] as $label => $source) {
    // warm up autoloading/reflection caches once, excluded from timing
    foreach ($collectClasses($source) as $class) {
        $rector->refactor($class);
    }

    $cpu = 0.0;
    $wall = 0.0;
    $totalCalls = 0;
    $changedNodes = 0;

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $classes = $collectClasses($source);

        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($classes as $class) {
            if ($rector->refactor($class) !== null) {
                ++$changedNodes;
            }
        }

        $cpu += $cpuSeconds() - $cpuStart;
        $wall += microtime(true) - $wallStart;
        $totalCalls += count($classes);
    }

    printf('%s%s', $label, PHP_EOL);
    printf('  classes per pass: %d, changed per pass: %d, refactor() calls: %d%s', $totalCalls / REPEAT, $changedNodes / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $cpu, $cpu / $totalCalls * 1_000_000, $cpu / REPEAT * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
}
