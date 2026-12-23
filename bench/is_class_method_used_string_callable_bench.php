<?php

declare(strict_types=1);

/**
 * Benchmark for IsClassMethodUsedAnalyzer::isClassMethodUsed() with the string callable check.
 *
 * The string callable check walks the whole class once more, for each private method that
 * none of the earlier checks found used. This bench drives the worst case: classes with
 * unused private methods and many strings, so every check runs for every method.
 *
 * Run on both branches to compare:
 *   php bench/is_class_method_used_string_callable_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use Rector\DeadCode\NodeAnalyzer\IsClassMethodUsedAnalyzer;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 30;         // classes in the file
const PRIVATE_METHODS = 20; // unused private methods per class, the worst case
const PUBLIC_METHODS = 20;  // public methods per class, each with strings and calls
const REPEAT = 10;          // outer repeats over all private methods

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$isClassMethodUsedAnalyzer = $rectorConfig->make(IsClassMethodUsedAnalyzer::class);

$source = "<?php\n\nnamespace Bench;\n\n";
for ($i = 0; $i < CLASSES; ++$i) {
    $source .= "final class SomeService{$i}\n{\n";

    for ($j = 0; $j < PUBLIC_METHODS; ++$j) {
        $source .= "    public function run{$j}(array \$values, string \$name): string\n    {\n";
        $source .= "        \$message = 'Item ' . \$name . ' has ' . count(\$values) . ' values';\n";
        $source .= "        \$label = \"{\$name}::label {\$message}\";\n";
        $source .= "        \$values = array_map('trim', \$values);\n";
        $source .= "        return \$this->format(\$message, \$label, [\$values, 'key' => 'value']);\n";
        $source .= "    }\n\n";
    }

    $source .= "    public function format(string \$message, string \$label, array \$values): string\n    {\n";
    $source .= "        return \$message . \$label . implode(', ', \$values);\n    }\n\n";

    for ($j = 0; $j < PRIVATE_METHODS; ++$j) {
        $source .= "    private function unused{$j}(): string\n    {\n        return 'unused';\n    }\n\n";
    }

    $source .= "}\n\n";
}

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var Class_[] $classes */
$classes = $betterNodeFinder->findInstanceOf($stmts, Class_::class);

$cases = [];
foreach ($classes as $class) {
    foreach ($class->getMethods() as $classMethod) {
        if (! $classMethod->isPrivate()) {
            continue;
        }

        $scope = $classMethod->getAttribute(AttributeKey::SCOPE);
        if (! $scope instanceof Scope) {
            throw new RuntimeException('Missing scope');
        }

        $cases[] = [$class, $classMethod, $scope];
    }
}

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function () use ($isClassMethodUsedAnalyzer, $cases): int {
    $usedCount = 0;
    foreach ($cases as [$class, $classMethod, $scope]) {
        if ($isClassMethodUsedAnalyzer->isClassMethodUsed($class, $classMethod, $scope)) {
            ++$usedCount;
        }
    }

    return $usedCount;
};

// warm up autoloading/reflection caches once, excluded from timing
$usedCount = $run();

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $run();
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

@unlink($sourceFilePath);

$totalCalls = REPEAT * count($cases);

printf('private methods: %d (used: %d), repeats: %d, isClassMethodUsed() calls: %d%s', count($cases), $usedCount, REPEAT, $totalCalls, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
