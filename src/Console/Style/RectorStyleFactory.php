<?php

declare(strict_types=1);

namespace Rector\Console\Style;

use Entropy\Console\Output\OutputColorizer;
use Entropy\Console\Output\OutputPrinter;
use Entropy\Console\Output\ProgressBar;

final readonly class RectorStyleFactory
{
    /**
     * @api
     */
    public function create(): RectorStyle
    {
        $outputPrinter = new OutputPrinter(new OutputColorizer());
        $progressBar = new ProgressBar();

        $rectorStyle = new RectorStyle($outputPrinter, $progressBar);

        $argv = $_SERVER['argv'] ?? [];

        // --debug is called
        if (in_array('--debug', $argv, true)) {
            $rectorStyle->setVerbosity(RectorStyle::VERBOSITY_DEBUG);
        }

        return $rectorStyle;
    }
}
