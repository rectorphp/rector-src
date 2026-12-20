<?php

declare(strict_types=1);

/**
 * Benchmark for the mixin skip of ClosureReturnTypeRector on closures inside class methods.
 *
 * The mixin skip resolved the enclosing method AST via AstResolver and scanned its returns
 * for every closure in a class method, even when the closure returns no $this->method() call.
 * The optimization checks the returned exprs for a $this->method() call first, a cheap node-only
 * check, before any AST or reflection resolve.
 *
 * This bench parses a class with many methods, each returning a closure that returns a plain
 * value, attaches scope, then drives the private isMixinClosureCallingMacro() over every closure.
 * Return type inference in refactor() costs far more and hides the difference, so it is left out.
 *
 * Run before and after the change to compare:
 *   php bench/closure_return_type_mixin_guard_bench.php
 *
 * Reports the fastest round of CPU time (user+sys); wall time is noisy under concurrent load.
 */

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Closure;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 60;
const REPEAT = 400;
const ROUNDS = 7;         // timed rounds, the fastest is reported to filter out load noise

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var ClosureReturnTypeRector $closureReturnTypeRector */
$closureReturnTypeRector = $rectorConfig->make(ClosureReturnTypeRector::class);

// mixin-shaped methods returning closures that return plain values, no $this->method() calls
$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeMixin\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function clause{$i}(): \\Closure\n    {\n";
    $source .= "        return function (string \$table) {\n";
    $source .= "            if (\$table === '') {\n";
    $source .= "                return new \\ArrayObject([]);\n";
    $source .= "            }\n\n";
    $source .= "            return new \\ArrayObject([\$table, strlen(\$table)]);\n";
    $source .= "        };\n";
    $source .= "    }\n\n";
}
$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var Closure[] $closures */
$closures = $betterNodeFinder->findInstanceOf($stmts, Closure::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$returnedExprsByClosure = [];
foreach ($closures as $key => $closure) {
    foreach ($betterNodeFinder->findReturnsScoped($closure) as $return) {
        if ($return->expr instanceof Expr) {
            $returnedExprsByClosure[$key][] = $return->expr;
        }
    }
}

$isMixinClosureCallingMacroMethod = new ReflectionMethod(ClosureReturnTypeRector::class, 'isMixinClosureCallingMacro');

$skipped = 0;
$run = static function () use (
    $closureReturnTypeRector,
    $closures,
    $returnedExprsByClosure,
    $isMixinClosureCallingMacroMethod,
    &$skipped
): void {
    $skipped = 0;
    foreach ($closures as $key => $closure) {
        if ($isMixinClosureCallingMacroMethod->invoke($closureReturnTypeRector, $closure, $returnedExprsByClosure[$key])) {
            ++$skipped;
        }
    }
};

// warm up caches once, excluded from timing
$run();

$cpu = INF;
for ($round = 0; $round < ROUNDS; ++$round) {
    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run();
    }

    $cpu = min($cpu, $cpuSeconds() - $cpuStart);
}

unlink($sourceFilePath);

$totalCalls = REPEAT * count($closures);

printf('closures: %d, skipped: %d, repeats: %d, calls per round: %d%s', count($closures), $skipped, REPEAT, $totalCalls, PHP_EOL);
printf('fastest round CPU: %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
