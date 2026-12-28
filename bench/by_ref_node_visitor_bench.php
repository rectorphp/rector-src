<?php

declare(strict_types=1);

/**
 * Benchmark for ByRefNodeVisitor.
 *
 * The visitor runs inside the decorating traversal, yet it started a nested traversal of its own
 * for every function-like (to mark variables named as a by-ref param or closure use), even when
 * the function-like has no by-ref param or use at all. Every method body was walked twice, and a
 * closure nested N levels deep was walked N + 1 times.
 *
 * The optimization tracks the by-ref variable names per function-like in enterNode()/leaveNode()
 * of the main traversal instead, so every node is visited once.
 *
 * This bench parses a class with methods holding nested closures and arrow functions, a few of them
 * with by-ref params and uses, calls by a static and by a dynamic name, then traverses it with
 * ByRefNodeVisitor only, dispatched by node type as in the real run.
 *
 * Run on both branches to compare:
 *   php bench/by_ref_node_visitor_bench.php
 *
 * Reports CPU time (user+sys), the fastest repeat and wall time; CPU is the reliable metric, wall is noisy
 * under concurrent load. The count of by-ref variables is the fingerprint.
 */

use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\ParserFactory;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\NodeVisitor\ByRefNodeVisitor;
use Rector\PhpParser\NodeVisitor\NodeTypeDispatchingNodeVisitor;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 60;        // methods, each with nested closures and arrow functions
const REPEAT = 200;        // outer repeats over the whole file

$rectorConfig = new LazyContainerFactory()->create();
$rectorConfig->boot();

$byRefNodeVisitor = $rectorConfig->make(ByRefNodeVisitor::class);

$source = "<?php\n\nnamespace Bench;\n\nclass SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $byRefParam = $i % 4 === 0 ? '&' : '';

    $source .= "    public function run{$i}(array {$byRefParam}\$items, int \$mode)\n    {\n";
    $source .= "        \$total = 0;\n";
    $source .= "        foreach (\$items as \$key => \$item) {\n";
    $source .= "            \$total += \$this->handle(\$key, \$item, \$mode);\n";
    $source .= "            \$this->{\$this->methods[\$key]}(\$item, \$total);\n";
    $source .= "            \$total += strlen(trim((string) \$key)) + count(\$items);\n";
    $source .= "        }\n\n";
    $source .= "        \$mapper = function (array \$values) use (\$mode, &\$total) {\n";
    $source .= "            return array_map(function (\$value) use (\$mode) {\n";
    $source .= "                \$filter = fn (\$inner) => \$inner > \$mode ? \$this->compute(\$inner, \$value) : null;\n";
    $source .= "                return \$filter(\$value) ?? \$this->fallback(\$value, \$mode) ?? self::DEFAULT;\n";
    $source .= "            }, \$values);\n";
    $source .= "        };\n\n";
    $source .= "        \$result = \$mapper(\$items);\n";
    $source .= "        \$items[] = \$total;\n\n";
    $source .= "        return [\$result, \$total, \$items];\n";
    $source .= "    }\n\n";
}

$source .= "}\n";

$stmts = new ParserFactory()->createForHostVersion()->parse($source);

$nodeTraverser = new NodeTraverser(new NodeTypeDispatchingNodeVisitor([$byRefNodeVisitor]));

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up once, excluded from timing
$nodeTraverser->traverse($stmts);

$wallStart = microtime(true);
$cpu = 0.0;
$fastest = INF;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $cpuStart = $cpuSeconds();
    $nodeTraverser->traverse($stmts);
    $repeatCpu = $cpuSeconds() - $cpuStart;

    $cpu += $repeatCpu;
    $fastest = min($fastest, $repeatCpu);
}

$wall = microtime(true) - $wallStart;

$byRefVariableCount = count(new NodeFinder()->find(
    $stmts,
    static fn (Node $node): bool => $node instanceof Variable && $node->getAttribute(AttributeKey::IS_BYREF_VAR) === true
));

printf('methods: %d, repeats: %d, by-ref variables: %d%s', METHODS, REPEAT, $byRefVariableCount, PHP_EOL);
printf('CPU:  %.4f s  (%.3f ms/traverse), fastest repeat %.3f ms%s', $cpu, $cpu / REPEAT * 1000, $fastest * 1000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
