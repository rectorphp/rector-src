<?php

declare(strict_types=1);

use PhpParser\Node\Stmt\ClassMethod;
use Rector\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

// methods with many calls and many dead assigns, the worst case of the by-ref call lookup per removed assign
const METHODS = 40;
const STMTS = 30;
const REPEAT = 8;

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rector = $rectorConfig->make(RemoveUnusedVariableAssignRector::class);

$source = "<?php\n\nnamespace Bench;\n\nfinal class Service\n{\n";
for ($method = 0; $method < METHODS; ++$method) {
    $source .= "    public function run{$method}(\\PDOStatement \$statement, array \$items): void\n    {\n";
    for ($stmt = 0; $stmt < STMTS; ++$stmt) {
        $source .= "        \$statement->bindValue(':value{$stmt}', \$items[{$stmt}]);\n";
        $source .= "        \$this->log(sprintf('%s', \$items[{$stmt}]), strlen('item'));\n";
        $source .= "        \$unused{$stmt} = {$stmt};\n";
    }

    $source .= "        \$statement->execute();\n    }\n\n";
}

$source .= "    private function log(string \$message, int \$length): void\n    {\n    }\n}\n";

$tempBase = tempnam(sys_get_temp_dir(), 'bench_');
$sourceFilePath = $tempBase . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$cpu = 0.0;
$remainingStmts = 0;

// the rule removes the assigns, so each repeat refactors a fresh parse, timing only the refactor() calls
for ($repeat = 0; $repeat <= REPEAT; ++$repeat) {
    $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

    /** @var ClassMethod[] $classMethods */
    $classMethods = $betterNodeFinder->findInstanceOf($stmts, ClassMethod::class);

    $cpuStart = $cpuSeconds();
    foreach ($classMethods as $classMethod) {
        $rector->refactor($classMethod);
    }

    // the first repeat warms up
    if ($repeat === 0) {
        continue;
    }

    $cpu += $cpuSeconds() - $cpuStart;
    foreach ($classMethods as $classMethod) {
        $remainingStmts += count((array) $classMethod->stmts);
    }
}

if (is_file($sourceFilePath)) {
    unlink($sourceFilePath);
}

if (is_file($tempBase)) {
    unlink($tempBase);
}

$totalCalls = REPEAT * (METHODS + 1);

printf('methods: %d, repeats: %d, refactor() calls: %d%s', METHODS + 1, REPEAT, $totalCalls, PHP_EOL);
printf('remaining stmts (fingerprint): %d%s', $remainingStmts, PHP_EOL);
printf('CPU:  %.4f s  (%.3f us/call)%s', $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
