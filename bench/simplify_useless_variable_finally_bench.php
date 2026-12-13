<?php

declare(strict_types=1);

/**
 * Benchmark for SimplifyUselessVariableRector finally check.
 *
 * Before the return variable is inlined in a try with finally, the finally stmts are searched
 * for the variable, as finally runs after the return expr. This bench measures the cost of that
 * search on a class with methods: try + finally reading the variable, try + finally not reading it,
 * and a plain assign + return.
 *
 * The rule mutates the nodes, so the file is parsed again before every repeat, outside of the timing.
 *
 * Run on both branches to compare:
 *   php bench/simplify_useless_variable_finally_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy
 * under concurrent load.
 */

use PhpParser\Node;
use Rector\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 150; // methods in the parsed class
const REPEAT = 40;   // outer repeats over the whole file

$rectorConfig = new LazyContainerFactory()->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(SimplifyUselessVariableRector::class);

$bodies = [
    // finally reads the variable - kept
    <<<'PHP'
        $response = null;
        try {
            $response = $next($request);
            return $response;
        } finally {
            $this->logger->info('first', ['count' => count($this->items)]);
            $this->logger->info('handled', ['status' => $response?->getStatusCode()]);
        }
PHP
,
    // finally does not read the variable - inlined
    <<<'PHP'
        try {
            $response = $next($request);
            return $response;
        } finally {
            $this->logger->info('first', ['count' => count($this->items)]);
            $this->logger->info('handled', ['items' => array_map(fn ($item) => $item->getId(), $this->items)]);
        }
PHP
,
    // no try - inlined
    <<<'PHP'
        $response = $next($request);
        return $response;
PHP
,
];

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n    private array \$items = [];\n\n    private \$logger;\n\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function handle{$i}(\$request, \$next)\n    {\n" . $bodies[$i % count($bodies)] . "\n    }\n\n";
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

/**
 * @return Node[]
 */
$parseNodes = static function () use ($testingParser, $betterNodeFinder, $rector, $sourceFilePath): array {
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    return $betterNodeFinder->find(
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
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

// warm up autoloading/reflection caches once, excluded from timing
foreach ($parseNodes() as $node) {
    $rector->refactor($node);
}

$cpu = 0.0;
$wall = 0.0;
$changed = 0;

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $nodes = $parseNodes();

    $wallStart = microtime(true);
    $cpuStart = $cpuSeconds();

    $changed = 0;
    foreach ($nodes as $node) {
        if ($rector->refactor($node) instanceof Node) {
            ++$changed;
        }
    }

    $cpu += $cpuSeconds() - $cpuStart;
    $wall += microtime(true) - $wallStart;
}

unlink($sourceFilePath);

printf('methods: %d, repeats: %d, nodes changed: %d%s', METHODS, REPEAT, $changed, PHP_EOL);
printf('CPU:  %.4f s  (%.3f ms/file pass)%s', $cpu, $cpu / REPEAT * 1000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
