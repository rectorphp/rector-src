<?php

declare(strict_types=1);

/**
 * Benchmark for ClassAnnotationMatcher::resolveTagFullyQualifiedName().
 *
 * Measures the cost of the exact case check of a docblock tag against a class, in 2 files:
 * - sibling - the "Name" class is in the namespace of the file
 * - imported - the "Name" class is imported with a use, next to other imports
 *
 * with 3 tags each:
 * - @Name - the class in the exact case, now with one more class lookup
 * - @name - the class in another case, a plain tag now, taken for the class before
 * - @since - no such class
 *
 * Names are cached per node, so the file is parsed again before each repeat, outside of timing.
 *
 * Run on both branches to compare:
 *   php bench/class_annotation_matcher_tag_case_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\ClassMethod;
use Rector\BetterPhpDocParser\PhpDocParser\ClassAnnotationMatcher;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100; // class methods per file, the tag is resolved once for each
const USES = 30;     // extra use imports in the "imported" file
const REPEAT = 100;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var ClassAnnotationMatcher $classAnnotationMatcher */
$classAnnotationMatcher = $rectorConfig->make(ClassAnnotationMatcher::class);

$createSource = static function (string $namespace, string $imports): string {
    $source = "<?php\n\nnamespace {$namespace};\n\n" . $imports . "\nfinal class SomeBenchClass\n{\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function method{$i}()\n    {\n    }\n\n";
    }

    return $source . "}\n";
};

$imports = "use PhpParser\\Node\\Name;\n";
for ($i = 0; $i < USES; ++$i) {
    $imports .= "use App\\Some\\Type{$i};\n";
}

$sources = [
    'sibling' => $createSource('PhpParser\\Node', ''),
    'imported' => $createSource('Bench', $imports),
];

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

printf('methods: %d, extra uses: %d, repeats: %d%s', METHODS, USES, REPEAT, PHP_EOL);

foreach ($sources as $sourceName => $source) {
    $sourceFilePath = sys_get_temp_dir() . '/bench_class_annotation_matcher_' . getmypid() . '_' . $sourceName . '.php';
    file_put_contents($sourceFilePath, $source);

    /**
     * Sets the current file too, its use imports are read from there
     *
     * @return ClassMethod[]
     */
    $collectClassMethods = static fn (): array => $betterNodeFinder->findInstanceOf(
        $testingParser->parseFileToDecoratedNodes($sourceFilePath),
        ClassMethod::class
    );

    foreach (['@Name', '@name', '@since'] as $tag) {
        // warm up autoloading/reflection caches once, excluded from timing
        $resolvedName = '';
        foreach ($collectClassMethods() as $classMethod) {
            $resolvedName = $classAnnotationMatcher->resolveTagFullyQualifiedName($tag, $classMethod);
        }

        $cpu = 0.0;
        $wall = 0.0;
        $totalCalls = 0;

        for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
            $classMethods = $collectClassMethods();

            $wallStart = microtime(true);
            $cpuStart = $cpuSeconds();

            foreach ($classMethods as $classMethod) {
                $classAnnotationMatcher->resolveTagFullyQualifiedName($tag, $classMethod);
            }

            $cpu += $cpuSeconds() - $cpuStart;
            $wall += microtime(true) - $wallStart;
            $totalCalls += count($classMethods);
        }

        printf('%s %s => %s%s', $sourceName, $tag, $resolvedName, PHP_EOL);
        printf('  CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
        printf('  wall: %.4f s%s', $wall, PHP_EOL);
    }

    unlink($sourceFilePath);
}
