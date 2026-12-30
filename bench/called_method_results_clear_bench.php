<?php

declare(strict_types=1);

/**
 * Benchmark for clearing the walked methods of PHPStan's CalledMethodProcessor in PHPStanNodeScopeResolver.
 *
 * PHPStan keeps the walk of each method, with its nodes and scopes, until the walk of its class ends. Rector
 * walks a trait alone, and walks a single class method again when a rule changes it, so these walks were
 * never removed and stayed in memory until the end of the run.
 *
 * This bench parses files of a trait with methods and a class using it, attaches scope (as the real run
 * does), then refreshes every method of a second class one by one, as ChangedNodeScopeRefresher does after
 * a rule changes a method. Every file has its own class names, as files of a real project do.
 *
 * Run on both branches to compare:
 *   php bench/called_method_results_clear_bench.php
 *
 * Reports CPU time (user+sys), the fastest repeat, the walked methods PHPStan still keeps, and memory
 * growth. CPU is the reliable time metric, wall is noisy under concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\CalledMethodProcessor;
use PHPStan\Analyser\MutatingScope;
use Rector\Application\ChangedNodeScopeRefresher;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\DependencyInjection\PHPStanServicesFactory;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const FILES = 10;   // files per repeat, each with its own class names
const METHODS = 15; // methods of the trait and of the refreshed class
const REPEAT = 5;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var ChangedNodeScopeRefresher $changedNodeScopeRefresher */
$changedNodeScopeRefresher = $rectorConfig->make(ChangedNodeScopeRefresher::class);

/** @var CalledMethodProcessor $calledMethodProcessor */
$calledMethodProcessor = $rectorConfig->make(PHPStanServicesFactory::class)->getByType(CalledMethodProcessor::class);

$countWalkedMethods = \Closure::bind(
    static fn (CalledMethodProcessor $calledMethodProcessor): int => array_sum(
        array_map(count(...), $calledMethodProcessor->walkedMethods)
    ),
    null,
    CalledMethodProcessor::class
);

$createSource = static function (string $suffix): string {
    $source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\n";

    $source .= "trait SomeTrait{$suffix}\n{\n    private array \$items = [];\n\n";
    for ($j = 0; $j < METHODS; ++$j) {
        $source .= "    public function traitMethod{$j}(string \$name): string\n    {\n";
        $source .= "        \$this->items[] = \$name;\n";
        $source .= "        return strtoupper(\$name) . count(\$this->items);\n    }\n\n";
    }

    $source .= "}\n\n";
    $source .= "final class UsingTrait{$suffix}\n{\n    use SomeTrait{$suffix};\n}\n\n";

    $source .= "final class Refreshed{$suffix}\n{\n    private int \$counter = 0;\n\n";
    for ($j = 0; $j < METHODS; ++$j) {
        $source .= "    public function method{$j}(int \$value): int\n    {\n";
        $source .= "        \$this->counter += \$value;\n";
        $source .= "        return \$this->counter * {$j};\n    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$fileCounter = 0;
$refreshedMethods = 0;

$run = static function () use (
    $testingParser,
    $betterNodeFinder,
    $changedNodeScopeRefresher,
    $createSource,
    &$fileCounter,
    &$refreshedMethods
): void {
    for ($i = 0; $i < FILES; ++$i) {
        $sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
        file_put_contents($sourceFilePath, $createSource((string) ++$fileCounter));

        $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

        $classes = $betterNodeFinder->findInstanceOf($stmts, Class_::class);
        foreach ($classes as $class) {
            if (! str_starts_with((string) $class->name, 'Refreshed')) {
                continue;
            }

            foreach ($class->getMethods() as $classMethod) {
                $scope = $classMethod->getAttribute(AttributeKey::SCOPE);
                if (! $scope instanceof MutatingScope || ! $classMethod instanceof ClassMethod) {
                    fwrite(STDERR, 'Class method is missing scope, bench would not hit the refresh path' . PHP_EOL);
                    exit(1);
                }

                $changedNodeScopeRefresher->refresh($classMethod, $sourceFilePath, $scope);
                ++$refreshedMethods;
            }
        }

        @unlink($sourceFilePath);
    }
};

// warm up autoloading/reflection caches once, excluded from timing
$run();

gc_collect_cycles();
$memoryStart = memory_get_usage();
$cpuStart = $cpuSeconds();
$fastestRepeat = INF;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $repeatStart = $cpuSeconds();
    $run();
    $fastestRepeat = min($fastestRepeat, $cpuSeconds() - $repeatStart);
}

$cpu = $cpuSeconds() - $cpuStart;

gc_collect_cycles();
$memory = memory_get_usage() - $memoryStart;

printf('files: %d, methods: %d trait + %d refreshed, repeats: %d%s', FILES * (REPEAT + 1), METHODS, METHODS, REPEAT, PHP_EOL);
printf('CPU:  %.4f s, fastest repeat %.2f ms%s', $cpu, $fastestRepeat * 1000, PHP_EOL);
printf('walked methods kept at the end: %d (of %d refreshed)%s', $countWalkedMethods($calledMethodProcessor), $refreshedMethods, PHP_EOL);
printf('memory growth: %.2f MB%s', $memory / 1024 / 1024, PHP_EOL);
