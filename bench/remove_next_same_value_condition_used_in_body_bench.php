<?php

declare(strict_types=1);

/**
 * Benchmark for the check of the if body in RemoveNextSameValueConditionRector.
 *
 * Before 2 ifs with the same condition are merged, the body of the first one is searched for a use of each variable
 * of the condition: ExprUsedInNodeAnalyzer runs on every node of the body, once per variable. A static property or
 * $this in the condition adds one more search of the body, for a static property, a call or an include, or for a
 * self::, static:: or parent:: call. All of these run only for 2 next ifs with the same condition.
 *
 * This bench runs the rule on methods with big if bodies, where the search has to visit the whole body: the variable
 * is used only in the last stmt, it is not used at all, or the condition reads a static property or a property of
 * $this, with and without a call in the body. The second if has a comment and no stmts and is followed by an echo,
 * so the rule never changes the nodes and they are parsed only once.
 *
 * Run on both branches to compare:
 *   php bench/remove_next_same_value_condition_used_in_body_bench.php
 *
 * Reports CPU time (user+sys); wall is noisy under concurrent load.
 */

use PhpParser\Node\Stmt\ClassMethod;
use Rector\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 50;     // methods in each parsed file
const IF_PAIRS = 4;     // pairs of ifs in each method
const BODY_STMTS = 40;  // stmts in the body of the first if
const REPEAT = 30;      // outer repeats over the whole set

$createBody = static function (string $bodyStmt, string $lastStmt): string {
    $body = '';
    for ($i = 0; $i < BODY_STMTS; ++$i) {
        $body .= '            ' . str_replace('{i}', (string) $i, $bodyStmt) . "\n";
    }

    return $body . '            ' . $lastStmt . "\n";
};

const WITH_CALL = '$sum += $items[{i}] * $factor + strlen($this->label . \'{i}\');';
const WITHOUT_CALL = '$sum += $items[{i}] * $factor + $limit;';

$ifsByKind = [
    'variable used in last stmt' => ['$value === null && $limit > 0', WITH_CALL, '$value = $sum;'],
    'variable not used' => ['$value === null && $limit > 0', WITH_CALL, 'echo $sum;'],
    'static property, call' => ['self::$cache === null', WITH_CALL, 'echo $sum;'],
    'static property, no call' => ['self::$cache === null', WITHOUT_CALL, 'echo $sum;'],
    'property of $this' => ['$this->label === \'x\'', WITHOUT_CALL, 'echo $sum;'],
];

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

/** @var RemoveNextSameValueConditionRector $removeNextSameValueConditionRector */
$removeNextSameValueConditionRector = $rectorConfig->make(RemoveNextSameValueConditionRector::class);

$createSource = static function (string $cond, string $bodyStmt, string $lastStmt) use ($createBody): string {
    $source = "<?php\n\ndeclare(strict_types=1);\n\nnamespace Bench;\n\nfinal class SomeClass\n{\n"
        . "    private static ?int \$cache = null;\n\n    private string \$label = 'x';\n\n";
    for ($i = 0; $i < METHODS; ++$i) {
        $source .= "    public function method{$i}(?int \$value, int \$limit, array \$items, int \$factor): ?int\n    {\n"
            . "        \$sum = 0;\n";
        for ($j = 0; $j < IF_PAIRS; ++$j) {
            $source .= "        if ({$cond}) {\n" . $createBody($bodyStmt, $lastStmt) . "        }\n\n"
                . "        // keep\n        if ({$cond}) {\n        }\n\n        echo {$j};\n\n";
        }

        $source .= "        return \$value;\n    }\n\n";
    }

    return $source . "}\n";
};

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @param ClassMethod[] $classMethods
 * @return int count of changed methods
 */
$run = static function (array $classMethods) use ($removeNextSameValueConditionRector): int {
    $changedCount = 0;
    foreach ($classMethods as $classMethod) {
        if ($removeNextSameValueConditionRector->refactor($classMethod) !== null) {
            ++$changedCount;
        }
    }

    return $changedCount;
};

printf(
    'methods: %d, if pairs: %d, body stmts: %d, repeats: %d%s',
    METHODS,
    IF_PAIRS,
    BODY_STMTS,
    REPEAT,
    PHP_EOL
);

foreach ($ifsByKind as $kind => [$cond, $bodyStmt, $lastStmt]) {
    $sourceFilePath = sys_get_temp_dir() . '/' . uniqid('bench_') . '.php';
    file_put_contents($sourceFilePath, $createSource($cond, $bodyStmt, $lastStmt));

    // parsing is not measured
    $classMethods = $betterNodeFinder->findInstanceOf(
        $testingParser->parseFileToDecoratedNodes($sourceFilePath),
        ClassMethod::class
    );

    unlink($sourceFilePath);

    // warm up autoloading/reflection caches once, excluded from timing
    $changedCount = $run($classMethods);

    $fastest = INF;
    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $repeatStart = $cpuSeconds();
        $run($classMethods);
        $fastest = min($fastest, $cpuSeconds() - $repeatStart);
    }

    $cpu = $cpuSeconds() - $cpuStart;

    printf(
        '%-28s %.4f s CPU  (%.2f us/if pair, fastest repeat %.4f s, changed %d of %d methods)%s',
        $kind . ':',
        $cpu,
        $cpu / (count($classMethods) * IF_PAIRS * REPEAT) * 1_000_000,
        $fastest,
        $changedCount,
        count($classMethods),
        PHP_EOL
    );
}
