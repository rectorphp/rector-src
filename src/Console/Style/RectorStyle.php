<?php

declare(strict_types=1);

namespace Rector\Console\Style;

use Entropy\Console\ConsoleTable\ConsoleTable;
use Entropy\Console\Output\OutputPrinter;
use Entropy\Console\Output\ProgressBar;

/**
 * Entropy-backed console style, replacing the former symfony/console SymfonyStyle.
 */
final class RectorStyle
{
    public const int VERBOSITY_QUIET = 16;

    public const int VERBOSITY_NORMAL = 32;

    public const int VERBOSITY_VERBOSE = 64;

    public const int VERBOSITY_DEBUG = 256;

    private int $verbosity = self::VERBOSITY_NORMAL;

    public function __construct(
        private readonly OutputPrinter $outputPrinter,
        private readonly ProgressBar $progressBar,
    ) {
    }

    public function setVerbosity(int $verbosity): void
    {
        $this->verbosity = $verbosity;
    }

    /**
     * @api used in tests
     */
    public function startRecording(): void
    {
        $this->outputPrinter->startRecording();
    }

    /**
     * @api used in tests
     */
    public function getRecordedOutput(): string
    {
        return $this->outputPrinter->getRecordedOutput();
    }

    public function isVerbose(): bool
    {
        return $this->verbosity >= self::VERBOSITY_VERBOSE;
    }

    public function isDebug(): bool
    {
        return $this->verbosity >= self::VERBOSITY_DEBUG;
    }

    public function writeln(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->writeln($message);
    }

    public function newLine(int $count = 1): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->newline($count);
    }

    public function title(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->title($message);
    }

    public function section(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->section($message);
    }

    public function success(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->success($message);
    }

    public function warning(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->warning($message);
    }

    public function note(string $message): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->writeln($message);
    }

    public function error(string $message): void
    {
        // errors are shown even in quiet mode, so failures are never swallowed
        $this->outputPrinter->error($message);
    }

    /**
     * @param string[] $items
     */
    public function listing(array $items): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->outputPrinter->listing($items);
    }

    /**
     * @param string[] $headers
     * @param array<array<string>> $rows
     */
    public function table(array $headers, array $rows): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $consoleTable = new ConsoleTable($this->outputPrinter);
        $consoleTable->render($headers, $rows);
    }

    public function ask(string $question, ?string $default = null): ?string
    {
        return $this->outputPrinter->ask($question, $default);
    }

    public function getErrorStyle(): self
    {
        return $this;
    }

    public function progressStart(int $max): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->progressBar->start($max);
    }

    public function progressAdvance(int $step = 1): void
    {
        if ($this->isQuiet()) {
            return;
        }

        $this->progressBar->advance($step);
    }

    private function isQuiet(): bool
    {
        return $this->verbosity <= self::VERBOSITY_QUIET;
    }
}
