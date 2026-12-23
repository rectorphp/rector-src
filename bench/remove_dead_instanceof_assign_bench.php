<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveDeadInstanceOfRector on an always-true instanceof with an assign.
 *
 * The change keeps only the assign for a negated instanceof (its stmts never run), and keeps the
 * assign in front of the if for a BooleanAnd. It only changes what is returned after the type check
 * matched, so the cost should stay the same.
 *
 * Run on both branches to compare:
 *   php bench/remove_dead_instanceof_assign_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\If_;
use Rector\DeadCode\Rector\If_\RemoveDeadInstanceOfRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 150; // methods, each with a negated, a plain and a BooleanAnd instanceof with assign
const REPEAT = 60;   // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveDeadInstanceOfRector::class);

$source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= "    public function run{$i}(array \$names): void\n    {\n";
    $source .= "        foreach (\$names as \$name) {\n";
    $source .= "            if (! (\$date = \$this->create(\$name)) instanceof \\DateTime) {\n                continue;\n            }\n";
    $source .= "            if ((\$other = \$this->create(\$name)) instanceof \\DateTime) {\n                echo \$other->format('Y');\n            }\n";
    $source .= "            if ((\$third = \$this->create(\$name)) instanceof \\DateTime && \$third->format('Y') === '2020') {\n                echo \$date->format('m');\n            }\n";
    $source .= "        }\n    }\n\n";
}

$source .= "    private function create(string \$name): \\DateTime\n    {\n        return new \\DateTime(\$name);\n    }\n}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var If_[] $ifs */
$ifs = $betterNodeFinder->findInstanceOf($stmts, If_::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$run = static function () use ($rector, $ifs): void {
    foreach ($ifs as $if) {
        // clone so the BooleanAnd cond change in one pass does not leak into the next repeat
        $rector->refactor(clone $if);
    }
};

// warm up autoloading/reflection caches once, excluded from timing
$run();

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    $run();
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

@unlink($sourceFilePath);

$totalCalls = REPEAT * count($ifs);

printf('ifs: %d, repeats: %d, refactor() calls: %d%s', count($ifs), REPEAT, $totalCalls, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
printf('wall: %.4f s%s', $wall, PHP_EOL);
