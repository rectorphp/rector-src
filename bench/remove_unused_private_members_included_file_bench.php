<?php

declare(strict_types=1);

use PhpParser\Node\Stmt\Class_;
use Rector\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector;
use Rector\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector;
use Rector\DependencyInjection\LazyContainerFactory;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\Testing\TestingParser\TestingParser;

require __DIR__ . '/../vendor/autoload.php';

const CLASSES = 150;
const REPEAT = 100;

$rectorConfig = (new LazyContainerFactory())->create();
$rectorConfig->boot();

/** @var TestingParser $testingParser */
$testingParser = $rectorConfig->make(TestingParser::class);

/** @var BetterNodeFinder $betterNodeFinder */
$betterNodeFinder = $rectorConfig->make(BetterNodeFinder::class);

$rectors = [
    RemoveUnusedPrivatePropertyRector::class => $rectorConfig->make(RemoveUnusedPrivatePropertyRector::class),
    RemoveUnusedPromotedPropertyRector::class => $rectorConfig->make(RemoveUnusedPromotedPropertyRector::class),
    RemoveUnusedPrivateMethodRector::class => $rectorConfig->make(RemoveUnusedPrivateMethodRector::class),
    RemoveUnusedPrivateClassConstantRector::class => $rectorConfig->make(RemoveUnusedPrivateClassConstantRector::class),
];

// all private members are used, so nothing is removed and every repeat visits the same nodes
$source = "<?php\n\nnamespace Bench;\n\n";
for ($i = 0; $i < CLASSES; ++$i) {
    $source .= "final class Service{$i}\n{\n";
    $source .= "    private const string PREFIX = 'prefix';\n\n";
    $source .= "    private string \$name = '';\n\n";
    $source .= "    public function __construct(\n        private int \$count\n    ) {\n    }\n\n";
    $source .= "    public function run(string \$name): string\n    {\n";
    $source .= "        \$this->name = \$name;\n";
    $source .= "        if (\$this->count > 0) {\n";
    $source .= "            foreach ([1, 2, 3] as \$value) {\n";
    $source .= "                \$name .= \$this->format(\$value);\n";
    $source .= "            }\n";
    $source .= "        }\n\n";
    $source .= "        return self::PREFIX . \$this->name . \$name;\n";
    $source .= "    }\n\n";
    $source .= "    private function format(int \$value): string\n    {\n        return (string) \$value;\n    }\n";
    $source .= "}\n\n";
}

$tempBase = tempnam(sys_get_temp_dir(), 'bench_');
$sourceFilePath = $tempBase . '.php';
file_put_contents($sourceFilePath, $source);

$stmts = $testingParser->parseFileToDecoratedNodes($sourceFilePath);

/** @var Class_[] $classes */
$classes = $betterNodeFinder->findInstanceOf($stmts, Class_::class);

$cpuSeconds = static function (): float {
    $usage = getrusage();
    return $usage['ru_utime.tv_sec'] + $usage['ru_utime.tv_usec'] / 1_000_000
        + $usage['ru_stime.tv_sec'] + $usage['ru_stime.tv_usec'] / 1_000_000;
};

foreach ($rectors as $rectorClass => $rector) {
    $run = static function () use ($rector, $classes): void {
        foreach ($classes as $class) {
            if ($rector->refactor($class) !== null) {
                throw new LogicException('A member was removed, the bench must not change the classes');
            }
        }
    };

    // warmup
    $run();

    $cpuStart = $cpuSeconds();
    for ($repeat = 0; $repeat < REPEAT; ++$repeat) {
        $run();
    }

    $cpu = $cpuSeconds() - $cpuStart;

    $totalCalls = REPEAT * count($classes);
    $shortClass = substr($rectorClass, strrpos($rectorClass, '\\') + 1);

    printf('%-40s CPU: %.4f s  (%.3f us/call)%s', $shortClass, $cpu, $cpu / $totalCalls * 1_000_000, PHP_EOL);
}

if (is_file($sourceFilePath)) {
    unlink($sourceFilePath);
}

if (is_file($tempBase)) {
    unlink($tempBase);
}
