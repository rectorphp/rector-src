<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Entropy\Console\Output\OutputColorizer;
use Entropy\Console\Output\OutputPrinter;
use Nette\Utils\Strings;
use Rector\Console\ExitCode;
use Rector\Scripts\Finder\FixtureFinder;

/**
 * A separator other than exactly "-----" makes the fixture silently run as a skip fixture, or splits it wrong
 */
final readonly class InvalidFixtureSeparatorDetector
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

        $invalidSeparatorLines = [];
        foreach ($fixtureFiles as $fixtureFile) {
            // paths outside current directory, e.g. other rector-* repositories, are kept absolute
            $relativeFilePath = str_starts_with($fixtureFile->getRealPath(), getcwd() . '/')
                ? substr($fixtureFile->getRealPath(), strlen(getcwd()) + 1)
                : $fixtureFile->getRealPath();

            $lines = Strings::split($fixtureFile->getContents(), '#\R#');
            foreach ($lines as $key => $line) {
                if ($line === '-----') {
                    continue;
                }

                if (! Strings::match($line, '#^\s*-{3,}\s*$#')) {
                    continue;
                }

                $invalidSeparatorLines[] = $relativeFilePath . ':' . ($key + 1);
            }
        }

        if ($invalidSeparatorLines === []) {
            $this->outputPrinter->success(sprintf('All %d fixtures have valid separator', count($fixtureFiles)));
            return ExitCode::SUCCESS;
        }

        $this->outputPrinter->error(
            'The following fixtures have invalid separator. Use exactly "-----" on its own line'
        );
        $this->outputPrinter->listing($invalidSeparatorLines);

        return ExitCode::FAILURE;
    }
}

$testDirectories = array_slice($_SERVER['argv'], 1);
if ($testDirectories === []) {
    $testDirectories = [__DIR__ . '/../tests', __DIR__ . '/../rules-tests'];
}

$invalidFixtureSeparatorDetector = new InvalidFixtureSeparatorDetector();
exit($invalidFixtureSeparatorDetector->run($testDirectories));
