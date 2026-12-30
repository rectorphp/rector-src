<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Entropy\Console\Output\OutputColorizer;
use Entropy\Console\Output\OutputPrinter;
use Nette\Utils\Strings;
use Rector\Console\ExitCode;
use Rector\Scripts\Finder\FixtureFinder;

/**
 * Fixtures in the same directory that differ only in namespace test the same thing
 */
final readonly class DuplicatedFixtureDetector
{
    private OutputPrinter $outputPrinter;

    public function __construct()
    {
        $this->outputPrinter = new OutputPrinter(new OutputColorizer());
    }

    /**
     * @param string[] $testDirectories
     */
    public function run(array $testDirectories): int
    {
        $fixtureFiles = FixtureFinder::find($testDirectories);

        $fixturePathsByHash = [];
        foreach ($fixtureFiles as $fixtureFile) {
            // paths outside current directory, e.g. other rector-* repositories, are kept absolute
            $relativeFilePath = str_starts_with($fixtureFile->getRealPath(), getcwd() . '/')
                ? substr($fixtureFile->getRealPath(), strlen(getcwd()) + 1)
                : $fixtureFile->getRealPath();

            // same directory means same config, only there are duplicates comparable
            $hash = md5(dirname($relativeFilePath) . $this->normalize($fixtureFile->getContents()));
            $fixturePathsByHash[$hash][] = $relativeFilePath;
        }

        $duplicatedFixturePaths = [];
        foreach ($fixturePathsByHash as $fixturePaths) {
            if (count($fixturePaths) < 2) {
                continue;
            }

            $duplicatedFixturePaths[] = implode(PHP_EOL . '   = ', $fixturePaths);
        }

        if ($duplicatedFixturePaths === []) {
            $this->outputPrinter->success(sprintf('All %d fixtures are unique', count($fixtureFiles)));
            return ExitCode::SUCCESS;
        }

        $this->outputPrinter->error(
            'The following fixtures differ only in namespace. Keep one of each group'
        );
        $this->outputPrinter->listing($duplicatedFixturePaths);

        return ExitCode::FAILURE;
    }

    private function normalize(string $fileContents): string
    {
        // keep namespace presence, as namespaced and global code resolve names differently
        $fileContents = Strings::replace($fileContents, '#^namespace\s+[^;]+;#m', 'namespace __NAMESPACE__;');

        // whitespace is kept, as format-preserving fixtures depend on it
        return trim(Strings::replace($fileContents, '#[ \t]+$#m', ''));
    }
}

$testDirectories = array_slice($_SERVER['argv'], 1);
if ($testDirectories === []) {
    $testDirectories = [__DIR__ . '/../tests', __DIR__ . '/../rules-tests'];
}

$duplicatedFixtureDetector = new DuplicatedFixtureDetector();
exit($duplicatedFixtureDetector->run($testDirectories));
