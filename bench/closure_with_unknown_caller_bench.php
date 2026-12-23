<?php

declare(strict_types=1);

/**
 * Benchmark for ClosureWithUnknownCallerNodeVisitor.
 *
 * The visitor marks closures kept as a value (array item, ternary, ??, ??=, match arm, return,
 * yield, arrow function body), so the first class callable guard skips a native function there.
 * It runs in the decorating traversal on every node of every file, so it must stay cheap.
 *
 * This bench parses a class with methods full of arrays, ternaries, match and returns
 * holding arrow functions that delegate to native functions, decorates it with scope and metadata,
 * and runs ArrowFunctionDelegatingCallToFirstClassCallableRector over every arrow function once.
 * Only the traversal with all decorating visitors is timed, as the new visitor runs there.
 *
 * Run on both branches to compare:
 *   php bench/closure_with_unknown_caller_bench.php
 *
 * Reports the fastest round of CPU time (user+sys); wall time is noisy under concurrent load.
 */

use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\NodeTraverser;
use PhpParser\ParserFactory;
use Rector\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 30;
const REPEAT = 20;
const ROUNDS = 5;         // timed rounds, the fastest is reported to filter out load noise

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var ArrowFunctionDelegatingCallToFirstClassCallableRector $arrowFunctionRector */
$arrowFunctionRector = $rectorConfig->make(ArrowFunctionDelegatingCallToFirstClassCallableRector::class);

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeFormType\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function options{$i}(?\\Closure \$normalize, string \$type, array \$items): array\n    {\n";
    $source .= "        \$items = array_map(fn (\$item) => strlen(\$item), \$items);\n";
    $source .= "        \$normalize = \$normalize ?: static fn (\$value) => trim(\$value);\n";
    $source .= "        \$normalize ??= static fn (\$value) => rtrim(\$value);\n";
    $source .= "        \$format = match (\$type) {\n";
    $source .= "            'left' => static fn (\$value) => ltrim(\$value),\n";
    $source .= "            default => static fn (\$value) => ucfirst(\$value),\n";
    $source .= "        };\n\n";
    $source .= "        return [\n";
    $source .= "            'choice_label' => static fn (\$choice) => ucfirst(\$choice),\n";
    $source .= "            'normalizer' => \$normalize,\n";
    $source .= "            'format' => \$format,\n";
    $source .= "            'count' => count(\$items),\n";
    $source .= "        ];\n";
    $source .= "    }\n\n";
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// the rule result, once: closures kept as a value must stay
$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var ArrowFunction[] $arrowFunctions */
$arrowFunctions = $betterNodeFinder->findInstanceOf($stmts, ArrowFunction::class);

$changed = 0;
foreach ($arrowFunctions as $arrowFunction) {
    if ($arrowFunctionRector->refactor($arrowFunction) !== null) {
        ++$changed;
    }
}

// the visitor runs in the decorating traversal, so time only that: all decorating visitors over a parsed file,
// scope resolution is left out, it costs far more and hides the difference
$decoratingNodeVisitorClasses = (new ReflectionClassConstant(
    LazyContainerFactory::class,
    'DECORATING_NODE_VISITOR_CLASSES'
))->getValue();
$decoratingNodeVisitors = array_map($rectorConfig->make(...), $decoratingNodeVisitorClasses);
$nodeTraverser = new NodeTraverser(...$decoratingNodeVisitors);
$parsedStmts = (new ParserFactory())->createForHostVersion()->parse($source);

// warm up once, excluded from timing
$nodeTraverser->traverse($parsedStmts);

$cpu = INF;
for ($round = 0; $round < ROUNDS; ++$round) {
    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $nodeTraverser->traverse($parsedStmts);
    }

    $cpu = min($cpu, $cpuSeconds() - $cpuStart);
}

unlink($sourceFilePath);

printf('arrow functions: %d, changed: %d, decorating visitors: %d, repeats: %d%s', count($arrowFunctions), $changed, count($decoratingNodeVisitors), REPEAT, PHP_EOL);
printf('fastest round CPU: %.4f s  (%.3f ms/traverse)%s', $cpu, $cpu / REPEAT * 1000, PHP_EOL);
