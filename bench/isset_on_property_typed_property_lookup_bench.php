<?php

declare(strict_types=1);

/**
 * Benchmark for IssetOnPropertyObjectToPropertyExistsRector typed property lookup.
 *
 * Drives refactor() over isset() of properties: by docblock subclass, by generic intersection
 * after "instanceof self", and by plain native type.
 *
 * Run on both branches to compare:
 *   php bench/isset_on_property_typed_property_lookup_bench.php
 */

use PhpParser\Node\Expr\Isset_;
use Rector\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 10;  // methods per case
const REPEAT = 200;  // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(IssetOnPropertyObjectToPropertyExistsRector::class);

$source = <<<'PHP'
<?php

namespace Bench;

abstract class Base
{
}

final class Child extends Base
{
    public string $name;

    public ?string $nullable = null;
}

/**
 * @template T
 */
class Node
{
}

/**
 * @extends Node<null>
 */
class ArrayNode extends Node
{
    /**
     * @var Node<$this>
     */
    protected Node $prototype;

PHP;

for ($i = 0; $i < METHODS; ++$i) {
    $source .= <<<PHP

    /**
     * @param Child \$base
     */
    public function docblockSubclass{$i}(Base \$base): bool
    {
        return isset(\$base->name);
    }

    public function genericIntersection{$i}(): bool
    {
        return \$this->prototype instanceof self && isset(\$this->prototype->prototype);
    }

    public function nativeType{$i}(Child \$child): bool
    {
        return isset(\$child->nullable);
    }

PHP;
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var Isset_[] $issets */
$issets = $betterNodeFinder->findInstanceOf($stmts, Isset_::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function () use ($rector, $issets): int {
    $changed = 0;
    foreach ($issets as $isset) {
        if ($rector->refactor($isset) !== null) {
            ++$changed;
        }
    }

    return $changed;
};

// warm up autoloading/reflection caches once, excluded from timing
$changed = $run();

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $run();
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

unlink($sourceFilePath);

$totalCalls = REPEAT * count($issets);

printf('issets: %d, changed: %d, repeats: %d, refactor() calls: %d%s', count($issets), $changed, REPEAT, $totalCalls, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
