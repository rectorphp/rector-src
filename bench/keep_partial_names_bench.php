<?php

declare(strict_types=1);

/**
 * Benchmark for keeping names written under an imported namespace, e.g. "Node\Expr\Assign" with "use PhpParser\Node;"
 *
 * Runs the post-rector chain (name importing, docblock importing, use adding, unused import removing)
 * over 2 files with many use imports, as these are searched for every partial name:
 *
 *  - partial: names are written under an imported namespace, so they are kept
 *  - short: the same classes are imported directly, so only the cost of the extra check is measured
 *
 * A fresh AST is needed for every run, so parsing is done outside of the measured section.
 *
 * Run on both branches to compare:
 *   php bench/keep_partial_names_bench.php
 *
 * Reports CPU time (user+sys) of the fastest and the median run; both resist noise of concurrent load.
 */

use Rector\Application\Provider\CurrentFileProvider;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Parser\RectorParser;
use Rector\PostRector\Application\PostFileProcessor;
use Rector\Testing\TestingParser\TestingParser;
use Rector\ValueObject\Application\File;

require __DIR__ . '/../vendor/autoload.php';

const METHODS = 60; // methods with names per file
const USES = 30;    // extra use imports per file
const WARMUP = 5;   // runs excluded from timing
const REPEAT = 60;  // measured runs

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

SimpleParameterProvider::setParameter(Option::AUTO_IMPORT_NAMES, true);
SimpleParameterProvider::setParameter(Option::AUTO_IMPORT_DOC_BLOCK_NAMES, true);
SimpleParameterProvider::setParameter(Option::IMPORT_SHORT_CLASSES, true);
SimpleParameterProvider::setParameter(Option::REMOVE_UNUSED_IMPORTS, true);

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var RectorParser $rectorParser */
$rectorParser = $rectorConfig->make(RectorParser::class);

/** @var CurrentFileProvider $currentFileProvider */
$currentFileProvider = $rectorConfig->make(CurrentFileProvider::class);

/** @var PostFileProcessor $postFileProcessor */
$postFileProcessor = $rectorConfig->make(PostFileProcessor::class);

$createSource = static function (string $classImports, string $namePrefix): string {
    $source = "<?php\n\nnamespace Bench;\n\n";
    for ($i = 0; $i < USES; ++$i) {
        $source .= "use App\\Some\\Type{$i};\n";
    }

    $source .= $classImports . "\nfinal class SomeClass\n{\n";

    // keep the extra imports used
    for ($i = 0; $i < USES; ++$i) {
        $source .= "    private Type{$i} \$property{$i};\n\n";
    }

    for ($i = 0; $i < METHODS; ++$i) {
        $source .= <<<CODE
    /**
     * @param {$namePrefix}Variable[] \$variables
     * @return iterable<{$namePrefix}Assign>
     */
    public function method{$i}(array \$variables, {$namePrefix}Variable \$variable): iterable
    {
        yield new {$namePrefix}Assign(\$variables[0], \$variable);
        yield new {$namePrefix}AssignRef(\$variables[0], \$variable);
    }


CODE;
    }

    return $source . "}\n";
};

$sources = [
    'partial' => $createSource("use PhpParser\\Node;\n", 'Node\\Expr\\'),
    'short' => $createSource(
        "use PhpParser\\Node\\Expr\\Assign;\nuse PhpParser\\Node\\Expr\\AssignRef;\nuse PhpParser\\Node\\Expr\\Variable;\n",
        ''
    ),
];

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

printf('methods: %d, extra uses: %d, runs: %d%s', METHODS, USES, REPEAT, PHP_EOL);

foreach ($sources as $name => $source) {
    $sourceFilePath = sys_get_temp_dir() . '/bench_keep_partial_names_' . getmypid() . '_' . $name . '.php';
    file_put_contents($sourceFilePath, $source);

    // the testing parser drops tokens, but these are needed to detect the written names
    $tokens = $rectorParser->parseFileContentToStmtsAndTokens($source)
        ->getTokens();

    $cpuTimes = [];
    for ($run = 0; $run < WARMUP + REPEAT; ++$run) {
        $stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

        $file = new File($sourceFilePath, $source);
        $file->hydrateStmtsAndTokens($stmts, $stmts, $tokens);
        $currentFileProvider->setFile($file);

        $cpuStart = $cpuSeconds();
        $postFileProcessor->traverse($file->getNewStmts(), $file);

        if ($run >= WARMUP) {
            $cpuTimes[] = $cpuSeconds() - $cpuStart;
        }
    }

    unlink($sourceFilePath);

    sort($cpuTimes);
    printf(
        '%-8s CPU best: %.2f ms/file, median: %.2f ms/file%s',
        $name,
        $cpuTimes[0] * 1000,
        $cpuTimes[intdiv(REPEAT, 2)] * 1000,
        PHP_EOL
    );
}
