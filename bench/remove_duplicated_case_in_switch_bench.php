<?php

declare(strict_types=1);

/**
 * Benchmark for RemoveDuplicatedCaseInSwitchRector.
 *
 * Before merging a case with the same stmts into an earlier one, the rule now checks the cases between them,
 * so a case with a call or a condition is not moved over another one.
 *
 * This bench parses a file with big switches - one over scalar cases, one over switch (true) conditions -
 * with duplicated stmts spread over the cases, and drives refactor() over every switch on deep copies.
 *
 * Run on both branches to compare:
 *   php bench/remove_duplicated_case_in_switch_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt\Switch_;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\CloningVisitor;
use Rector\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CASES = 60;      // cases in each switch
const DISTINCT = 6;    // distinct case bodies, so each body repeats CASES / DISTINCT times
const SWITCHES = 20;   // switches of each kind in the parsed class
const REPEAT = 5;      // outer repeats over the whole set

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveDuplicatedCaseInSwitchRector::class);

$createSource = static function (): string {
    $source = "<?php\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n";

    for ($i = 0; $i < SWITCHES; ++$i) {
        $scalarCases = '';
        $dynamicCases = '';
        for ($j = 0; $j < CASES; ++$j) {
            $body = $j % DISTINCT;
            $scalarCases .= "            case 'name{$j}':\n                return \$this->modify(\$value, {$body});\n";
            $dynamicCases .= "            case str_starts_with(\$value, 'prefix{$j}'):\n                return \$this->modify(\$value, {$body});\n";
        }

        $source .= <<<PHP
    public function scalar{$i}(string \$name, string \$value)
    {
        switch (\$name) {
{$scalarCases}        }

        return null;
    }

    public function dynamic{$i}(string \$value)
    {
        switch (true) {
{$dynamicCases}        }

        return null;
    }


PHP;
    }

    return $source . "    private function modify(string \$value, int \$mode): string\n    {\n        return \$value;\n    }\n}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $createSource());

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);
@unlink($sourceFilePath);

/** @var Switch_[] $switches */
$switches = $betterNodeFinder->findInstanceOf($stmts, Switch_::class);

// the rule changes the cases in place, so each run gets its own deep copy, made outside timing
$nodeTraverser = new NodeTraverser(new CloningVisitor());
$copies = [];
for ($repeat = 0; $repeat <= REPEAT; ++$repeat) {
    $copies[] = $nodeTraverser->traverse($switches);
}

$run = static function (array $switches) use ($rector): void {
    foreach ($switches as $switch) {
        $rector->refactor($switch);
    }
};

// warm up autoloading/reflection caches once, excluded from timing
$run(array_pop($copies));

$wallStart = microtime(true);
$cpuStart = $cpuSeconds();

foreach ($copies as $copy) {
    $run($copy);
}

$cpu = $cpuSeconds() - $cpuStart;
$wall = microtime(true) - $wallStart;

printf('switches: %d, cases each: %d, repeats: %d, refactor() calls: %d%s', count($switches), CASES, REPEAT, REPEAT * count($switches), PHP_EOL);
printf('  CPU:  %.4f s  (%.3f ms/switch)%s', $cpu, $cpu / (REPEAT * count($switches)) * 1_000, PHP_EOL);
printf('  wall: %.4f s%s', $wall, PHP_EOL);
