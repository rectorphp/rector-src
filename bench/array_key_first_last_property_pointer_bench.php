<?php

declare(strict_types=1);

/**
 * Benchmark for the class pass of ArrayKeyFirstLastRector.
 *
 * The rule looks for a prev(), next(), current() or pos() call in the methods of a class, so it can skip the
 * reset() + key() pair on a property whose pointer another method moves. This bench parses a file of many classes,
 * most without any pointer call, some with a reset() + key() pair on a property and some also moving that pointer,
 * attaches scope (as the real run does), then drives refactor() over every node the rule subscribes to.
 *
 * Run on both branches to compare:
 *   php bench/array_key_first_last_property_pointer_bench.php
 *
 * Reports CPU time (user+sys) and the fastest repeat; CPU is the reliable metric, wall is noisy under
 * concurrent load. The count of changed nodes is the fingerprint.
 */

use PhpParser\Node;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\Php73\Rector\FuncCall\ArrayKeyFirstLastRector;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;
use Rector\ValueObject\Application\File;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 100; // classes in the parsed file
const METHODS = 8;   // plain methods per class
const REPEAT = 50;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

SimpleParameterProvider::setParameter(Option::PHP_VERSION_FEATURES, 70300);

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$source = "<?php\n\nnamespace Bench;\n\n";
for ($i = 0; $i < CLASSES; ++$i) {
    $source .= "final class Service{$i}\n{\n    private array \$items = [];\n\n";
    for ($j = 0; $j < METHODS; ++$j) {
        $source .= "    public function method{$j}(array \$values): int\n    {\n";
        $source .= "        foreach (\$values as \$value) {\n            \$this->items[] = \$value * {$j};\n        }\n\n";
        $source .= "        return count(\$this->items) + strlen(implode(',', \$values));\n    }\n\n";
    }

    if ($i % 5 === 0) {
        $source .= "    public function first()\n    {\n        reset(\$this->items);\n        return key(\$this->items);\n    }\n\n";
    }

    if ($i % 10 === 0) {
        $source .= "    public function moveNext(): void\n    {\n        next(\$this->items);\n    }\n\n";
    }

    $source .= "}\n\n";
}

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$rector = $rectorConfig->make(ArrayKeyFirstLastRector::class);
$file = new File($sourceFilePath, $source);
$file->hydrateStmtsAndTokens($stmts, $stmts, []);
$rectorConfig->make(CurrentFileProvider::class)->setFile($file);

/** @var Node[] $nodes */
$nodes = $betterNodeFinder->find(
    $stmts,
    static function (Node $node) use ($rector): bool {
        foreach ($rector->getNodeTypes() as $nodeType) {
            if ($node instanceof $nodeType) {
                return true;
            }
        }

        return false;
    }
);

/** @var Node\Expr\FuncCall[] $keyFuncCalls */
$keyFuncCalls = $betterNodeFinder->find(
    $stmts,
    static fn (Node $node): bool => $node instanceof Node\Expr\FuncCall && $node->name instanceof Node\Name
        && $node->name->toString() === 'key'
);

$changed = 0;
$run = static function () use ($rector, $nodes, $keyFuncCalls, &$changed): void {
    $changed = 0;
    foreach ($nodes as $node) {
        // the rule removes the reset() stmt, so pass a copy of the stmts
        if ($node instanceof Node\Stmt\ClassMethod) {
            $node = clone $node;
        }

        if ($rector->refactor($node) instanceof Node) {
            ++$changed;
        }
    }

    // the rule renames the key() call itself
    foreach ($keyFuncCalls as $keyFuncCall) {
        $keyFuncCall->name = new Node\Name('key');
    }
};

// warm up autoloading/reflection caches once, excluded from timing
$run();

$cpuStart = $cpuSeconds();
$fastestRepeat = INF;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $repeatStart = $cpuSeconds();
    $run();
    $fastestRepeat = min($fastestRepeat, $cpuSeconds() - $repeatStart);
}

$cpu = $cpuSeconds() - $cpuStart;
@unlink($sourceFilePath);

printf('nodes: %d, repeats: %d, changed per repeat: %d%s', count($nodes), REPEAT, $changed, PHP_EOL);
printf('CPU:  %.4f s, fastest repeat %.3f ms%s', $cpu, $fastestRepeat * 1000, PHP_EOL);
