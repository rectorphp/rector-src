<?php

declare(strict_types=1);

/**
 * Benchmark for PromotedPropertyCandidateResolver, used by ClassPropertyAssignToConstructorPromotionRector.
 *
 * A param changed after "$this->prop = $param;" must not be promoted, so for every candidate
 * ChangedVariableAnalyzer now walks the constructor stmts after the assign and resolves reflection
 * of calls that get the param as an argument.
 *
 * This bench parses a file of many classes whose constructors read the params later - in plain expressions
 * and as call arguments - so no candidate is skipped and the full walk runs. The resolver is read-only,
 * so the same nodes are reused across repeats.
 *
 * Run on both branches to compare:
 *   php bench/promoted_property_changed_param_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php80\NodeAnalyzer\PromotedPropertyCandidateResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\ValueObject\MethodName;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 150; // classes in the parsed file
const REPEAT = 40;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var PromotedPropertyCandidateResolver $promotedPropertyCandidateResolver */
$promotedPropertyCandidateResolver = $rectorConfig->make(PromotedPropertyCandidateResolver::class);

$source = "<?php\n\nnamespace Bench;\n\n";
for ($i = 0; $i < CLASSES; ++$i) {
    $source .= <<<PHP
final class SomeClass{$i}
{
    private string \$name;

    private array \$items;

    private int \$count;

    private string \$slug;

    public function __construct(string \$name, array \$items, \\Psr\\Log\\LoggerInterface \$logger)
    {
        \$this->name = \$name;
        \$this->items = \$items;

        \$this->count = count(\$items);
        \$this->slug = str_replace(' ', '-', strtolower(\$name));

        foreach (\$items as \$key => \$item) {
            if (in_array(\$item, ['a', 'b'], true)) {
                \$logger->info(sprintf('%s: %s', \$name, \$key));
            }
        }

        \$callback = static fn (string \$value): string => trim(\$value);
        \$this->items = array_map(\$callback, array_values(\$items));
    }
}


PHP;
}

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
unlink($sourceFilePath);

/** @var Class_[] $classes */
$classes = $betterNodeFinder->findInstanceOf($stmts, Class_::class);

$run = static function () use ($classes, $promotedPropertyCandidateResolver): int {
    $candidateCount = 0;

    foreach ($classes as $class) {
        $constructClassMethod = $class->getMethod(MethodName::CONSTRUCT);
        if (! $constructClassMethod instanceof ClassMethod) {
            continue;
        }

        $candidateCount += count(
            $promotedPropertyCandidateResolver->resolveFromClass($class, $constructClassMethod, false)
        );
    }

    return $candidateCount;
};

// warm up autoloading/reflection caches once, excluded from timing
$candidateCount = $run();

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $run();
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

printf('classes: %d, repeats: %d, candidates per run: %d%s', CLASSES, REPEAT, $candidateCount, PHP_EOL);
printf('  CPU:  %.4f s  (%.3f ms/class)%s', $cpu, $cpu / (REPEAT * CLASSES) * 1_000, PHP_EOL);
printf('  wall: %.4f s%s', $wall, PHP_EOL);
