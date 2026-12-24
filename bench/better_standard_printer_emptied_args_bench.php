<?php

declare(strict_types=1);

/**
 * Benchmark for keeping the format-preserved print when all args of a call are removed in BetterStandardPrinter::pArray().
 *
 * php-parser bails on an emptied args list, so the whole call was reprinted from scratch.
 * Now only the list between the parentheses is cut. The source has multi-line method chains,
 * half of them get all args of one call removed, the other half stay untouched.
 *
 * Run before and after #9431 to compare:
 *   php bench/better_standard_printer_emptied_args_bench.php
 *
 * Reports CPU time (user+sys); CPU is the reliable metric, wall is noisy under concurrent load.
 * The output md5 differs between branches, as the chains now keep their newlines.
 */

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\CloningVisitor;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Printer\BetterStandardPrinter;

require __DIR__ . '/../vendor/autoload.php';

const CHAINS = 500; // pairs of emptied + untouched method chains
const REPEAT = 300; // prints

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var BetterStandardPrinter $betterStandardPrinter */
$betterStandardPrinter = $rectorConfig->make(BetterStandardPrinter::class);

$source = "<?php\n\n";
for ($i = 0; $i < CHAINS; ++$i) {
    $source .= "\$response{$i}\n    ->assertStatus(301)\n    ->assertSee('foo', \$escape)\n    ->assertHeader('X-Id', \$i);\n\n";
    $source .= "\$query{$i}\n    ->where('id', \$i)\n    ->orderBy('created_at', 'desc')\n    ->get();\n\n";
}

$parser = (new ParserFactory())->createForNewestSupportedVersion();
$oldStmts = $parser->parse($source);
$tokens = $parser->getTokens();

$newStmts = (new NodeTraverser(new CloningVisitor()))->traverse($oldStmts);

// what AssertStatusToAssertMethodRector does: rename the call and remove all its args
$nodeTraverser = new NodeTraverser(new class() extends NodeVisitorAbstract {
    public function enterNode(Node $node): ?Node
    {
        if ($node instanceof MethodCall && $node->name instanceof Identifier && $node->name->toString() === 'assertStatus') {
            $node->name = new Identifier('assertMovedPermanently');
            $node->args = [];
        }

        return null;
    }
});
$newStmts = $nodeTraverser->traverse($newStmts);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up autoloading once, excluded from timing
$printed = $betterStandardPrinter->printFormatPreserving($newStmts, $oldStmts, $tokens);

$cpuStart = $cpuSeconds();
for ($i = 0; $i < REPEAT; ++$i) {
    $betterStandardPrinter->printFormatPreserving($newStmts, $oldStmts, $tokens);
}

$cpu = $cpuSeconds() - $cpuStart;

printf("chains:         %d\n", CHAINS * 2);
printf("prints:         %d\n", REPEAT);
printf("CPU total:      %.3f s\n", $cpu);
printf("CPU per print:  %.3f ms\n", $cpu / REPEAT * 1000);
printf("kept newlines:  %d\n", substr_count($printed, "\n    ->assertMovedPermanently()"));
printf("output md5:     %s\n", md5($printed));
