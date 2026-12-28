<?php

declare(strict_types=1);

/**
 * Benchmark for PHPStanNodeScopeResolver::processNodes() with a throw or return below a switch that covers every value.
 *
 * PHPStan takes such a statement as the default case of the switch, does not walk it and reports
 * no UnreachableStatementNode for it, so it was left without a scope. The change processes it after the
 * PHPStan walk, with the scope of the first case condition, for each switch without a default case.
 *
 * Three cases:
 *   - "no switch": a real file without any switch, the most common case - shows what looking for
 *     a switch in every node costs, as there is nothing to process
 *   - "real": a big real file with a switch without default - shows what the extra
 *     lookup of the statements below each switch costs
 *   - "exhaustive": a throw below exhaustive switches in methods and in property hooks - shows the cost of
 *     the extra processing, and that the statements without a scope drop to 0
 *
 * Run on both branches to compare:
 *   php bench/php_stan_node_scope_resolver_exhaustive_switch_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load. The fastest repeat is the most stable number to compare.
 */

use PhpParser\Node;
use PhpParser\Node\Stmt;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpDocParser\NodeTraverser\SimpleCallableNodeTraverser;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const REPEAT = 20;

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

$sourceFilePaths = [
    'no switch' => __DIR__ . '/../vendor/nikic/php-parser/lib/PhpParser/BuilderFactory.php',
    'real' => __DIR__ . '/../vendor/nikic/php-parser/lib/PhpParser/NodeVisitor/NameResolver.php',
    'exhaustive' => __DIR__ . '/Source/ExhaustiveSwitchSource.php',
];

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

printf('PHPStanNodeScopeResolver::processNodes() exhaustive switch benchmark%s', PHP_EOL);
printf('  repeat=%d%s', REPEAT, PHP_EOL);
printf('%s', PHP_EOL);

foreach ($sourceFilePaths as $case => $sourceFilePath) {
    // warm up autoloading / reflection once, excluded from timing
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    $stmtCount = 0;
    $unscopedStmtCount = 0;
    SimpleCallableNodeTraverser::traverse($stmts, static function (Node $node) use (
        &$stmtCount,
        &$unscopedStmtCount
    ): null {
        if ($node instanceof Stmt) {
            ++$stmtCount;
            if ($node->getAttribute(AttributeKey::SCOPE) === null) {
                ++$unscopedStmtCount;
            }
        }

        return null;
    });

    $fastestRepeat = INF;
    $cpuStart = $cpuSeconds();
    $wallStart = hrtime(true);

    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $repeatCpuStart = $cpuSeconds();
        $testingParser->parseFileToDecoratedNodes($sourceFilePath);
        $fastestRepeat = min($fastestRepeat, $cpuSeconds() - $repeatCpuStart);
    }

    printf(
        '  %-10s  cpu=%.4fs  fastest repeat=%.2fms  wall=%.4fs  stmts=%d  without scope=%d%s',
        $case,
        $cpuSeconds() - $cpuStart,
        $fastestRepeat * 1000,
        (hrtime(true) - $wallStart) / 1_000_000_000,
        $stmtCount,
        $unscopedStmtCount,
        PHP_EOL
    );
}
