<?php

declare(strict_types=1);

/**
 * Benchmark for SideEffectNodeDetector.
 *
 * The detector runs on every node of the searched expr, so the cheap checks have to come first. E.g. the type
 * of a method caller is needed only for createMock() and createStub().
 *
 * This bench runs detect() on exprs of a different kind, each parsed once with its scope.
 *
 * Run on both branches to compare:
 *   php bench/side_effect_node_detector_bench.php
 *
 * Reports CPU time (user+sys); wall is noisy under concurrent load.
 */

use PhpParser\Node\Expr\Assign;
use Rector\DeadCode\SideEffect\SideEffectNodeDetector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50;  // methods in each parsed file, one expr in each
const REPEAT = 200;  // outer repeats over the whole set

const EXPRS = [
    '$items[1] . $value . $items[2]',
    'count($items) > 2 && isset($items[1])',
    '$this->load($value)',
    '$this->next->next->load($value)',
    'self::create($value)',
    'new \stdClass()',
];

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var SideEffectNodeDetector $sideEffectNodeDetector */
$sideEffectNodeDetector = $rectorConfig->make(SideEffectNodeDetector::class);

$createSource = static function (string $expr): string {
    $source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
    $source .= "    public SomeClass \$next;\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function method{$i}(string \$value, array \$items): void\n    {\n";
        $source .= "        \$result = {$expr};\n    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @param Assign[] $assigns
 * @return int count of exprs with a side effect
 */
$run = static function (array $assigns) use ($sideEffectNodeDetector): int {
    $detectedCount = 0;
    foreach ($assigns as $assign) {
        if ($sideEffectNodeDetector->detect($assign->expr)) {
            ++$detectedCount;
        }
    }

    return $detectedCount;
};

printf('exprs: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);

foreach (EXPRS as $expr) {
    $sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($expr));

    // parsing is not measured
    $assigns = $betterNodeFinder->findInstanceOf(
        $testingParser->parseFileToDecoratedNodes($sourceFilePath),
        Assign::class
    );

    unlink($sourceFilePath);

    // warm up autoloading/reflection caches once, excluded from timing
    $detectedCount = $run($assigns);

    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run($assigns);
    }

    $cpu = $cpuSeconds() - $cpuStart;

    printf(
        '%-40s %.4f s CPU  (%.2f us/expr, detected %d of %d)%s',
        $expr,
        $cpu,
        $cpu / (count($assigns) * REPEAT) * 1_000_000,
        $detectedCount,
        count($assigns),
        PHP_EOL
    );
}
