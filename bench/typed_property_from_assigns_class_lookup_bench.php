<?php

declare(strict_types=1);

/**
 * Benchmark for TypedPropertyFromAssignsRector::refactor().
 *
 * Measures the cost of inferring the type of private properties in a file with many classes.
 * Before, every property searched the whole file again to find its own class by name. Now the
 * rule passes the Class_ node it already has.
 *
 * All classes live in one file, as reflection only sees the first parsed file. Every Class_ node
 * is passed to refactor(), so the same script runs on both branches. The file is parsed again
 * before each repeat, outside of timing, because the rule adds property types.
 *
 * Run on both branches to compare:
 *   php bench/typed_property_from_assigns_class_lookup_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector;
use Rector\ValueObject\Application\File;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 30;    // classes per file
const PROPERTIES = 10; // private properties per class
const REPEAT = 30;     // outer repeats over the whole file

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var CurrentFileProvider $currentFileProvider */
$currentFileProvider = $rectorConfig->make(CurrentFileProvider::class);

$rector = $rectorConfig->make(TypedPropertyFromAssignsRector::class);

$source = "<?php\n\nnamespace Bench;\n\n";
for ($c = 0; $c < CLASSES; ++$c) {
    $source .= "final class SomeClass{$c}\n{\n";
    for ($p = 0; $p < PROPERTIES; ++$p) {
        $source .= "    private \$name{$p};\n";
    }

    $source .= "\n    public function run()\n    {\n";
    for ($p = 0; $p < PROPERTIES; ++$p) {
        $source .= "        \$this->name{$p} = 'value {$p}';\n";
    }

    $source .= "    }\n}\n\n";
}

$sourceFilePath = sys_get_temp_dir() . '/bench_typed_property_from_assigns_' . getmypid() . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return Class_[]
 */
$collectClasses = static function () use (
    $source,
    $sourceFilePath,
    $testingParser,
    $betterNodeFinder,
    $currentFileProvider
): array {
    /** @var Stmt[] $stmts */
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    $file = new File($sourceFilePath, $source);
    $file->hydrateStmtsAndTokens($stmts, $stmts, []);
    $currentFileProvider->setFile($file);

    return $betterNodeFinder->findInstanceOf($stmts, Class_::class);
};

printf('classes: %d, properties per class: %d, repeats: %d%s', CLASSES, PROPERTIES, REPEAT, PHP_EOL);

// warm up autoloading/reflection caches once, excluded from timing
foreach ($collectClasses() as $class) {
    $rector->refactor($class);
}

$cpu = 0.0;
$wall = 0.0;
$calls = 0;
$changed = 0;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $classes = $collectClasses();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    foreach ($classes as $class) {
        if ($rector->refactor($class) !== null) {
            ++$changed;
        }
    }

    $cpu += $cpuSeconds() - $cpuStart;
    $wall += microtime(true) - $wallStart;
    $calls += count($classes);
}

unlink($sourceFilePath);

printf('  classes per pass: %d, changed per pass: %d, refactor() calls: %d%s', $calls / REPEAT, $changed / REPEAT, $calls, PHP_EOL);
printf('  CPU:  %.4f s  (%.3f us/call, %.3f ms/pass)%s', $cpu, $cpu / $calls * 1_000_000, $cpu / REPEAT * 1000, PHP_EOL);
printf('  wall: %.4f s%s', $wall, PHP_EOL);
