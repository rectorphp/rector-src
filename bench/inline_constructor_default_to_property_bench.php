<?php

declare(strict_types=1);

/**
 * Benchmark for InlineConstructorDefaultToPropertyRector.
 *
 * Before a constructor assign is moved to the property default, the rule checks that no former stmt
 * could set or use the property. Each stmt is checked once, so the cost per assign should stay about the
 * same with more assigns in the constructor.
 *
 * This bench runs the rule on constructors of 5, 20 and 60 assigns. Every other assign is a param, that
 * stays in the constructor, the rest is an empty array, that is moved to the property.
 * The file is parsed again before every repeat, so the rule always gets nodes no one changed yet.
 *
 * Run on both branches to compare:
 *   php bench/inline_constructor_default_to_property_bench.php
 *
 * Reports CPU time (user+sys); wall is noisy under concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 20;                 // classes in the parsed file
const PROPERTY_COUNTS = [5, 20, 60]; // properties assigned in each constructor
const REPEAT = 10;                  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var InlineConstructorDefaultToPropertyRector $inlineConstructorDefaultToPropertyRector */
$inlineConstructorDefaultToPropertyRector = $rectorConfig->make(InlineConstructorDefaultToPropertyRector::class);

$createSource = static function (int $propertyCount): string {
    $source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench{$propertyCount};\n\n";
    for ($i = 0; $i < CLASSES; ++$i) {
        $properties = '';
        $assigns = '';
        for ($j = 0; $j < $propertyCount; ++$j) {
            $value = $j % 2 === 0 ? '$items' : '[]';
            $properties .= "    private array \$property{$j};\n\n";
            $assigns .= "        \$this->property{$j} = {$value};\n";
        }

        $source .= "final class SomeClass{$i}\n{\n" . $properties;
        $source .= "    public function __construct(array \$items)\n    {\n" . $assigns . "    }\n}\n\n";
    }

    return $source;
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/** @param Class_[] $classes */
$run = static function (array $classes) use ($inlineConstructorDefaultToPropertyRector): void {
    foreach ($classes as $class) {
        if (! $inlineConstructorDefaultToPropertyRector->refactor($class) instanceof Class_) {
            fwrite(STDERR, 'The rule did not change the class, bench would not hit the check' . PHP_EOL);
            exit(1);
        }
    }
};

printf('classes: %d, repeats: %d%s', CLASSES, REPEAT, PHP_EOL);

foreach (PROPERTY_COUNTS as $propertyCount) {
    $sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($propertyCount));

    $cpu = 0.0;

    // the first run warms up autoloading/reflection caches, excluded from timing
    for ($repeat = 0; $repeat <= REPEAT; ++$repeat) {
        // parsing is not measured
        $classes = $betterNodeFinder->findInstanceOf(
            $testingParser->parseFileToDecoratedNodes($sourceFilePath),
            Class_::class
        );

        $cpuStart = $cpuSeconds();
        $run($classes);

        if ($repeat > 0) {
            $cpu += $cpuSeconds() - $cpuStart;
        }
    }

    unlink($sourceFilePath);

    printf(
        '%2d properties: %.4f s CPU  (%.1f us/class)%s',
        $propertyCount,
        $cpu,
        $cpu / (CLASSES * REPEAT) * 1_000_000,
        PHP_EOL
    );
}
