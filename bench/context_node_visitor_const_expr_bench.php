<?php

declare(strict_types=1);

/**
 * Benchmark for ContextNodeVisitor constant expression tracking.
 *
 * ClosureToArrowFunctionRector must skip closures in constant expressions (PHP 8.5 allows
 * closures there, but not arrow functions). ContextNodeVisitor tracks the depth of property
 * defaults, constants, param defaults and static vars owner node in enterNode()/leaveNode() of the
 * main traversal, and resets it in every function-like body. No extra traversal.
 *
 * This bench parses a class full of properties, constants, params with defaults, static vars
 * and closures, then traverses it with ContextNodeVisitor only.
 *
 * Run on both branches to compare:
 *   php bench/context_node_visitor_const_expr_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy
 * under concurrent load.
 */

use PhpParser\NodeTraverser;
use PhpParser\ParserFactory;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\NodeVisitor\ContextNodeVisitor;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 60;        // methods, each with const, property, params, static var and closures
const REPEAT = 50;         // outer repeats over the whole file

$rectorConfig = new LazyContainerFactory()->create();
$rectorConfig->boot();

$contextNodeVisitor = $rectorConfig->make(ContextNodeVisitor::class);

$source = "<?php\n\nnamespace Bench;\n\nclass SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public const \\Closure CALLBACK{$i} = static function (int \$value): int {\n";
    $source .= "        return \$value;\n";
    $source .= "    };\n\n";
    $source .= "    public const array ITEMS{$i} = ['first' => 1, 'second' => [2, 3]];\n\n";
    $source .= "    private array \$items{$i} = ['a' => 1, 'b' => 2];\n\n";
    $source .= "    public function run{$i}(array \$items, int \$mode = 1, ?string \$name = null, array \$options = ['x' => 1])\n    {\n";
    $source .= "        static \$cache = [];\n";
    $source .= "        \$result = array_map(function (\$item, int \$factor = 2) {\n";
    $source .= "            return \$item * \$factor;\n";
    $source .= "        }, \$items);\n\n";
    $source .= "        foreach (\$result as \$key => \$value) {\n";
    $source .= "            \$cache[\$key] = array_filter(\$value, static fn (\$single) => \$single > \$mode);\n";
    $source .= "        }\n\n";
    $source .= "        return \$this->handle(\$cache, \$name, \$options);\n";
    $source .= "    }\n\n";
}

$source .= "}\n";

$stmts = new ParserFactory()->createForHostVersion()->parse($source);

$nodeTraverser = new NodeTraverser($contextNodeVisitor);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up once, excluded from timing
$nodeTraverser->traverse($stmts);

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $nodeTraverser->traverse($stmts);
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

printf('methods: %d, repeats: %d%s', METHODS, REPEAT, PHP_EOL);
printf('CPU:  %.4f s  (%.3f ms/traverse)%s', $cpu, $cpu / REPEAT * 1000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
