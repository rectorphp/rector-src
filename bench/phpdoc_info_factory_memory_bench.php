<?php

declare(strict_types=1);

/**
 * Benchmark for the memory held by PhpDocInfoFactory after a file is done.
 *
 * The factory cached every PhpDocInfo by node object id in a plain array, and a PhpDocInfo held its node,
 * while the node holds the PhpDocInfo in its attribute. So no node with a docblock was ever freed:
 * memory grew with every processed file.
 *
 * Each round parses the same file into a new AST, creates the PhpDocInfo of every node, then drops the
 * AST, like the file processor does once a file is done.
 *
 * Run on both branches to compare:
 *   php bench/phpdoc_info_factory_memory_bench.php [file]
 *
 * The garbage collector is disabled, same as in bin/rector.php, so a node is only freed when nothing
 * holds it, including a cycle.
 *
 * Reports the memory in use after each batch of rounds, and CPU time (user+sys) per round.
 */

use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\DependencyInjection\LazyContainerFactory;

require __DIR__ . '/../vendor/autoload.php';

const ROUNDS = 300;
const REPORT_EVERY = 50;
const WARMUP_ROUNDS = 5;

$filePath = $argv[1] ?? __DIR__ . '/../src/BetterPhpDocParser/PhpDocInfo/PhpDocInfo.php';
$fileContents = file_get_contents($filePath);
if ($fileContents === false) {
    fwrite(STDERR, "Unable to read {$filePath}\n");
    exit(1);
}

// same as bin/rector.php: without the garbage collector, a cycle is never freed
gc_disable();

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

$phpDocInfoFactory = $rectorConfig->make(PhpDocInfoFactory::class);
$parser = (new ParserFactory())->createForHostVersion();

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$round = static function () use ($parser, $fileContents, $phpDocInfoFactory): int {
    $visitor = new class($phpDocInfoFactory) extends NodeVisitorAbstract {
        public int $phpDocInfoCount = 0;

        public function __construct(
            private readonly PhpDocInfoFactory $phpDocInfoFactory
        ) {
        }

        public function enterNode(Node $node): null
        {
            if ($this->phpDocInfoFactory->createFromNode($node) !== null) {
                ++$this->phpDocInfoCount;
            }

            return null;
        }
    };

    $stmts = $parser->parse($fileContents);
    (new NodeTraverser($visitor))->traverse($stmts ?? []);

    return $visitor->phpDocInfoCount;
};

for ($i = 0; $i < WARMUP_ROUNDS; ++$i) {
    $phpDocInfoCount = $round();
}

$startMemory = memory_get_usage();

printf("%d PhpDocInfo per round\n\n", $phpDocInfoCount);
printf("%8s %14s %16s\n", 'rounds', 'memory (MB)', 'growth (MB)');

$start = $cpuSeconds();
for ($i = 1; $i <= ROUNDS; ++$i) {
    $round();

    if ($i % REPORT_EVERY === 0) {
        $cpu = $cpuSeconds() - $start;
        $memory = memory_get_usage();
        printf("%8d %14.1f %16.1f\n", $i, $memory / 1024 / 1024, ($memory - $startMemory) / 1024 / 1024);
        $start = $cpuSeconds() - $cpu;
    }
}

printf("\nCPU per round: %.2f ms\n", ($cpuSeconds() - $start) / ROUNDS * 1000);
