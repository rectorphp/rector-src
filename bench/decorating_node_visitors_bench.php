<?php

declare(strict_types=1);

/**
 * Benchmark for the decorating node visitors, that run on every parsed file and on every refreshed node.
 *
 * There are 15 of them, 11 in core and 4 in rector-laravel. The traverser called enterNode() and leaveNode()
 * of each one on every node, 30 calls per node, while most visitors work with a few node types only. Now the core
 * ones say which node types they need and run as a single visitor, that calls only those matching the node class.
 *
 * This bench parses a class with many methods of common code, then repeats only the decorating traversal over it,
 * without PHPStan. The traverser is taken from PHPStanNodeScopeResolver - the same entry point on both branches.
 *
 * Run on both branches to compare:
 *   php bench/decorating_node_visitors_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node;
use PhpParser\NodeTraverser;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\NodeTypeResolver\PHPStan\Scope\PHPStanNodeScopeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 100;  // methods in the parsed file
const REPEAT = 100;   // outer repeats over the whole file

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$phpStanNodeScopeResolver = $rectorConfig->make(PHPStanNodeScopeResolver::class);

/** @var NodeTraverser $nodeTraverser */
$nodeTraverser = (new ReflectionProperty(PHPStanNodeScopeResolver::class, 'nodeTraverser'))->getValue(
    $phpStanNodeScopeResolver
);

$source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nfinal class SomeService\n{\n    private array \$items = [];\n\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function method{$i}(array \$values, ?string \$name = null): array\n    {\n";
    $source .= "        if (\$name === null || \$values === []) {\n            return \$this->items;\n        }\n\n";
    $source .= "        foreach (\$values as \$key => \$value) {\n";
    $source .= "            if (isset(\$this->items[\$key])) {\n                continue;\n            }\n\n";
    $source .= "            \$this->items[\$key] = sprintf('%s: %s', \$name, trim((string) \$value));\n        }\n\n";
    $source .= "        \$result = array_filter(\$this->items, fn (string \$item): bool => \$item !== '');\n";
    $source .= "        \$this->log(\$name, count(\$result) + 1);\n\n";
    $source .= "        return \$result;\n    }\n\n";
}

$source .= "    private function log(string \$name, int \$count): void\n    {\n    }\n}\n";

$sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$nodes = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
$nodeCount = count($betterNodeFinder->findInstanceOf($nodes, Node::class));

unlink($sourceFilePath);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up autoloading/reflection caches once, excluded from timing
$nodeTraverser->traverse($nodes);

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $nodeTraverser->traverse($nodes);
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

printf('methods: %d, nodes: %d, repeats: %d%s', METHODS, $nodeCount, REPEAT, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/node)%s', $cpu, $cpu / ($nodeCount * REPEAT) * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
