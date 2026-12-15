<?php

declare(strict_types=1);

/**
 * Benchmark for name importing with and without "partial imports".
 *
 * Runs the post-rector chain (name importing, docblock importing, use adding, unused import removing)
 * over a file with many imported, fully qualified and docblock names. A fresh AST is needed for every
 * run, so parsing is done outside of the measured section.
 *
 * Run on both branches to compare the default cost:
 *   php bench/partial_imports_bench.php
 *
 * Run with the option enabled:
 *   php bench/partial_imports_bench.php --partial
 *
 * Reports CPU time (user+sys) of the fastest and the median run; both resist noise of concurrent load.
 */

use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PostRector\Application\PostFileProcessor;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 60; // methods with names to import per file
const WARMUP = 5;   // runs excluded from timing
const REPEAT = 60;  // measured runs

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

SimpleParameterProvider::setParameter(Option::AUTO_IMPORT_NAMES, true);
SimpleParameterProvider::setParameter(Option::AUTO_IMPORT_DOC_BLOCK_NAMES, true);
SimpleParameterProvider::setParameter(Option::IMPORT_SHORT_CLASSES, true);
SimpleParameterProvider::setParameter(Option::REMOVE_UNUSED_IMPORTS, true);

$isPartial = in_array('--partial', $argv, true);
if ($isPartial) {
    // plain string, so the script runs on the branch without the option too
    SimpleParameterProvider::setParameter('partial_imports', ['PhpParser\Node']);
}

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var PostFileProcessor $postFileProcessor */
$postFileProcessor = $rectorConfig->make(PostFileProcessor::class);

$source = "<?php\n\nnamespace Bench;\n\nuse PhpParser\\Node\\Expr\\Assign;\nuse PhpParser\\Node\\Expr\\Variable;\n\nfinal class SomeClass\n{\n";
for ($i = 0; $i < METHODS; ++$i) {
    $source .= <<<CODE
    /**
     * @param Variable[] \$variables
     * @return iterable<\PhpParser\Node\Expr\Assign>
     */
    public function method{$i}(array \$variables, \PhpParser\NodeTraverser \$nodeTraverser): iterable
    {
        yield new Assign(\$variables[0], \$variables[1]);
        yield new \PhpParser\Node\Expr\AssignRef(\$variables[0], \$variables[1]);
    }


CODE;
}

$source .= "}\n";

$sourceFilePath = tempnam(sys_get_temp_dir(), 'bench_') . '.php';
file_put_contents($sourceFilePath, $source);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

$cpuTimes = [];
for ($run = 0; $run < WARMUP + REPEAT; ++$run) {
    $file = $testingParser->parseFilePathToFile($sourceFilePath);

    $cpuStart = $cpuSeconds();
    $postFileProcessor->traverse($file->getNewStmts(), $file);

    if ($run >= WARMUP) {
        $cpuTimes[] = $cpuSeconds() - $cpuStart;
    }
}

@unlink($sourceFilePath);

sort($cpuTimes);

printf('partial: %s, methods: %d, runs: %d%s', $isPartial ? 'yes' : 'no', METHODS, REPEAT, PHP_EOL);
printf('CPU best: %.2f ms/file, median: %.2f ms/file%s', $cpuTimes[0] * 1000, $cpuTimes[intdiv(REPEAT, 2)] * 1000, PHP_EOL);
