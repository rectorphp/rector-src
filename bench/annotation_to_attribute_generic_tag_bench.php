<?php

declare(strict_types=1);

/**
 * Benchmark for AnnotationToAttributeRector::processGenericTags() and joinTagsOnSameLine().
 *
 * For every generic doc tag it scans the whole configured annotation list, comparing
 * strtolower($desiredTag) with the tag name. Upgrade sets configure many entries, so this is a
 * per-tag linear scan.
 *
 * 1. "unknown tag": refactor() over many class methods whose docblock holds a single generic tag
 * that is NOT in the config (the common case). A bare generic tag is not a DoctrineAnnotationTagValueNode,
 * so the processDoctrineAnnotationClasses()/matchAnnotationToAttribute() path is skipped and only the
 * processGenericTags() scan is exercised.
 *
 * No Behat entry is configured here, as in the Doctrine and Symfony sets.
 *
 * 2. "behat": the Behat entries are added to the config, then docblocks with a few common tags and a Behat step or hook configured with
 * useValueAsAttributeArgument, with more tags on its line, e.g. "@BeforeScenario @database @slow".
 * Each repeat runs on fresh clones of the methods, so every docblock is parsed and converted once,
 * as in a real run.
 *
 * Run on both branches to compare:
 *   php bench/annotation_to_attribute_generic_tag_bench.php
 *
 * Reports CPU time (user+sys), the fastest repeat and wall time; CPU is the reliable metric, wall is
 * noisy under concurrent load. The attribute count is the fingerprint, it must not change.
 */

use Behat\Hook\BeforeScenario;
use Behat\Step\Then;
use Behat\Step\When;
use PhpParser\Node\Stmt\ClassMethod;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php80\Rector\Class_\AnnotationToAttributeRector;
use Rector\Php80\ValueObject\AnnotationToAttribute;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const ENTRIES = 400; // configured annotation-to-attribute entries
const METHODS = 100; // class methods with a generic doc tag per pass
const REPEAT = 200;  // outer repeats over the whole set
const BEHAT_REPEAT = 40; // outer repeats over the behat set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(AnnotationToAttributeRector::class);

$annotationsToAttributes = [];
for ($i = 0; $i < ENTRIES; ++$i) {
    $annotationsToAttributes[] = new AnnotationToAttribute('Bench\\SomeAnnotation' . $i);
}

$rector->configure($annotationsToAttributes);

$annotationsToAttributes[] = new AnnotationToAttribute('BeforeScenario', BeforeScenario::class, useValueAsAttributeArgument: true);
$annotationsToAttributes[] = new AnnotationToAttribute('When', When::class, useValueAsAttributeArgument: true);
$annotationsToAttributes[] = new AnnotationToAttribute('Then', Then::class, useValueAsAttributeArgument: true);

$parseClassMethods = static function (string $source) use ($testingParser, $betterNodeFinder): array {
    $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
    file_put_contents($sourceFilePath, $source);

    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
    @unlink($sourceFilePath);

    return $betterNodeFinder->findInstanceOf($stmts, ClassMethod::class);
};

$source = "<?php\n\nnamespace Bench;\n\nclass SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    // a bare generic tag deliberately absent from the configured entries
    $source .= "    /**\n     * @freshTag{$i}\n     */\n    public function method{$i}()\n    {\n    }\n\n";
}

$source .= "}\n";

/** @var ClassMethod[] $classMethods */
$classMethods = $parseClassMethods($source);

$behatSource = "<?php\n\nnamespace Bench;\n\nclass SomeContext\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $behatSource .= match ($i % 3) {
        0 => "    /**\n     * Clean up.\n     *\n     * @BeforeScenario @database @slow\n     */\n",
        1 => "    /**\n     * @param string \$name\n     * @Then I see @tom in the list {$i}\n     * @return void\n     */\n",
        default => "    /**\n     * @When I click {$i}\n     * @throws \\RuntimeException\n     */\n",
    };
    $behatSource .= "    public function step{$i}(string \$name = '')\n    {\n    }\n\n";
}

$behatSource .= "}\n";

/** @var ClassMethod[] $behatClassMethods */
$behatClassMethods = $parseClassMethods($behatSource);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$measure = static function (string $label, int $repeat, callable $prepare, callable $run) use (
    $cpuSeconds
): void {
    // warm up autoloading/reflection caches once, excluded from timing
    $run($prepare());

    $cpu = 0.0;
    $fastest = INF;
    $attributeCount = 0;
    $wallStart = microtime(true);

    for ($i = 0; $i < $repeat; ++$i) {
        $classMethods = $prepare();

        $cpuStart = $cpuSeconds();
        $attributeCount = $run($classMethods);
        $repeatCpu = $cpuSeconds() - $cpuStart;

        $cpu += $repeatCpu;
        $fastest = min($fastest, $repeatCpu);
    }

    $wall = microtime(true) - $wallStart;

    printf('%s: repeats: %d, attributes per repeat: %d%s', $label, $repeat, $attributeCount, PHP_EOL);
    printf('  CPU:  %.4f s, fastest repeat %.2f ms%s', $cpu, $fastest * 1000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall, PHP_EOL);
};

$run = static function (array $classMethods) use ($rector): int {
    $attributeCount = 0;
    foreach ($classMethods as $classMethod) {
        $rector->refactor($classMethod);
        $attributeCount += count($classMethod->attrGroups);
    }

    return $attributeCount;
};

$measure('unknown tag', REPEAT, static fn (): array => $classMethods, $run);

$rector->configure($annotationsToAttributes);

$measure('behat', BEHAT_REPEAT, static fn (): array => array_map(
    static fn (ClassMethod $classMethod): ClassMethod => clone $classMethod,
    $behatClassMethods
), $run);
