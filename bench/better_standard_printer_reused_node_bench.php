<?php

declare(strict_types=1);

/**
 * Benchmark for the parentheses check of reused nodes in BetterStandardPrinter::p().
 *
 * A node a rule moves under a new parent keeps its original tokens, so php-parser skips the parentheses the new
 * parent needs. The printer checked this for a reused ternary only; it now checks every operator node, and walks
 * the last operand of a prefix operator. This bench parses a file of many statements with operators, casts and
 * prefix operators, moves the expression of each one under a new "=== true" (as SimplifyBoolIdenticalTrueRector
 * and similar rules do), then prints it format-preserving, as the real run does.
 *
 * Run on both branches to compare:
 *   php bench/better_standard_printer_reused_node_bench.php
 *
 * Reports CPU time (user+sys) and the fastest repeat; CPU is the reliable metric, wall is noisy under concurrent
 * load. The md5 of the printed code is the fingerprint.
 */

use PhpParser\Node;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Expression;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\CloningVisitor;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Parser\RectorParser;
use Rector\PhpParser\Printer\BetterStandardPrinter;

require __DIR__ . '/../vendor/autoload.php';

const STATEMENTS = 300; // groups of statements in the parsed file
const REPEAT = 30;      // prints

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var BetterStandardPrinter $betterStandardPrinter */
$betterStandardPrinter = $rectorConfig->make(BetterStandardPrinter::class);

/** @var RectorParser $rectorParser */
$rectorParser = $rectorConfig->make(RectorParser::class);

$source = "<?php\n\n";
for ($i = 0; $i < STATEMENTS; ++$i) {
    $source .= "\$a{$i} || \$b && \$c{$i} > 1;\n";
    $source .= "\$x{$i} + \$y * \$z - strlen(\$s{$i}) . 'suffix';\n";
    $source .= "! \$flag{$i} instanceof SomeClass;\n";
    $source .= "(string) \$value{$i} ?? 'default';\n";
    $source .= "@include \$file{$i};\n";
    $source .= "\$items{$i}[\$key] ?: \$other->method(\$i, \$j{$i});\n";
}

$stmtsAndTokens = $rectorParser->parseFileContentToStmtsAndTokens($source);
$oldStmts = $stmtsAndTokens->getStmts();
$oldTokens = $stmtsAndTokens->getTokens();

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$printed = '';
$run = static function () use ($betterStandardPrinter, $oldStmts, $oldTokens, &$printed): void {
    $newStmts = (new NodeTraverser(new CloningVisitor()))->traverse($oldStmts);
    foreach ($newStmts as $stmt) {
        if ($stmt instanceof Expression) {
            $stmt->expr = new Identical($stmt->expr, new ConstFetch(new Name('true')));
        }
    }

    $printed = $betterStandardPrinter->printFormatPreserving($newStmts, $oldStmts, $oldTokens);
};

// warm up autoloading once, excluded from timing
$run();

$cpuStart = $cpuSeconds();
$fastestRepeat = INF;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $repeatStart = $cpuSeconds();
    $run();
    $fastestRepeat = min($fastestRepeat, $cpuSeconds() - $repeatStart);
}

$cpu = $cpuSeconds() - $cpuStart;

printf('statements: %d, prints: %d%s', STATEMENTS * 6, REPEAT, PHP_EOL);
printf('CPU:  %.4f s, fastest repeat %.3f ms%s', $cpu, $fastestRepeat * 1000, PHP_EOL);
printf('output md5: %s%s', md5($printed), PHP_EOL);
