<?php

declare(strict_types=1);

/**
 * Benchmark for ThrowWithPreviousExceptionRector::refactor().
 *
 * Measures the cost of looking up the $message parameter of the thrown exception on three groups:
 * - native - \LogicException without arguments, the message is the first parameter
 * - message later - the first parameter is $retryAfter, the message goes to a named argument
 * - unchanged - the previous exception is already passed, skipped early
 *
 * Every Catch_ node is passed to refactor(), so the same script runs on both branches. The file is
 * parsed again before each repeat, outside of timing, because the rule adds arguments.
 *
 * Run on both branches to compare:
 *   php bench/throw_with_previous_exception_message_param_bench.php
 *
 * Reports CPU time (user+sys) and wall time; CPU is the reliable metric, wall is noisy under
 * concurrent load.
 */

use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Catch_;
use Rector\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CATCHES = 300; // catches per group
const REPEAT = 10;   // outer repeats over each group

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(ThrowWithPreviousExceptionRector::class);

$groups = [
    'native' => 'new \LogicException()',
    'message later' => 'new RetryAfterException()',
    'unchanged' => "new \\LogicException('message', 0, \$exception)",
];

// one file for all groups, as reflection only sees the first parsed file
$source = "<?php\n\nnamespace Bench;\n\n";
$source .= "final class RetryAfterException extends \\Exception\n{\n";
$source .= "    public function __construct(int|string|null \$retryAfter = null, string \$message = '', ?\\Throwable \$previous = null, int \$code = 0)\n    {\n";
$source .= "        parent::__construct(\$message, \$code, \$previous);\n    }\n}\n\n";
$source .= "final class SomeClass\n{\n";
foreach (array_values($groups) as $group => $new) {
    for ($i = 0; $i < CATCHES; ++$i) {
        $source .= "    public function run{$group}_{$i}(): void\n    {\n";
        $source .= "        try {\n            \$this->process();\n        } catch (\\RuntimeException \$exception) {\n            throw {$new};\n        }\n";
        $source .= "    }\n\n";
    }
}

$source .= "}\n";

$sourceFilePath = sys_get_temp_dir() . '/bench_throw_with_previous_exception_' . getmypid() . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

/**
 * @return Catch_[][]
 */
$collectCatches = static function () use ($sourceFilePath, $testingParser, $betterNodeFinder): array {
    /** @var Stmt[] $stmts */
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    return array_chunk($betterNodeFinder->findInstanceOf($stmts, Catch_::class), CATCHES);
};

printf('catches per group: %d, repeats: %d%s', CATCHES, REPEAT, PHP_EOL);

// warm up autoloading/reflection caches once, excluded from timing
foreach (array_merge(...$collectCatches()) as $catch) {
    $rector->refactor($catch);
}

$cpu = array_fill(0, count($groups), 0.0);
$wall = array_fill(0, count($groups), 0.0);
$changed = array_fill(0, count($groups), 0);

for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
    foreach ($collectCatches() as $group => $catches) {
        $wallStart = microtime(true);
        $cpuStart = $cpuSeconds();

        foreach ($catches as $catch) {
            if ($rector->refactor($catch) !== null) {
                ++$changed[$group];
            }
        }

        $cpu[$group] += $cpuSeconds() - $cpuStart;
        $wall[$group] += microtime(true) - $wallStart;
    }
}

unlink($sourceFilePath);

$totalCalls = REPEAT * CATCHES;
foreach (array_keys($groups) as $group => $label) {
    printf('%s%s', $label, PHP_EOL);
    printf('  changed per pass: %d, refactor() calls: %d%s', $changed[$group] / REPEAT, $totalCalls, PHP_EOL);
    printf('  CPU:  %.4f s  (%.3f us/call)%s', $cpu[$group], $cpu[$group] / $totalCalls * 1_000_000, PHP_EOL);
    printf('  wall: %.4f s%s', $wall[$group], PHP_EOL);
}
