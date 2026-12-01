<?php

declare(strict_types=1);

namespace Rector\Console\Command;

use Entropy\Console\Contract\CommandInterface;
use Nette\Utils\Json;
use Rector\Configuration\ConfigDumper;
use Rector\Console\ExitCode;

/**
 * @see \Rector\Tests\Configuration\ConfigDumperTest
 */
final readonly class DumpConfigCommand implements CommandInterface
{
    public function __construct(
        private ConfigDumper $configDumper
    ) {
    }

    public function getName(): string
    {
        return 'dump-config';
    }

    public function getDescription(): string
    {
        return 'Dump the resolved configuration (paths, rules with configuration, skips) as JSON';
    }

    /**
     * @param string $config Path to config file, read by the container before the command runs
     *
     * @option $config -c
     *
     * @api invoked via reflection by the Entropy console application
     *
     * @return ExitCode::*
     */
    public function run(string $config = ''): int
    {
        echo Json::encode($this->configDumper->dump(), pretty: true) . PHP_EOL;

        return ExitCode::SUCCESS;
    }
}
