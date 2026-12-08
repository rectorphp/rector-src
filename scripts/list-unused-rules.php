<?php

declare(strict_types=1);

use Entropy\Console\Output\OutputColorizer;
use Entropy\Console\Output\OutputPrinter;
use Rector\Configuration\Deprecation\Contract\DeprecatedInterface;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Scripts\Finder\RectorClassFinder;
use Rector\Scripts\Finder\RectorSetFilesFinder;
use Rector\Scripts\Resolver\UsedRectorClassResolver;

require __DIR__ . '/../vendor/autoload.php';

// 1. find all rector rules in here and in all vendor/rector dirs
$rectorClassFinder = new RectorClassFinder();

$rectorClasses = $rectorClassFinder->find([
    __DIR__ . '/../rules',
    __DIR__ . '/../vendor/rector/rector-doctrine',
    __DIR__ . '/../vendor/rector/rector-phpunit',
    __DIR__ . '/../vendor/rector/rector-pest',
    __DIR__ . '/../vendor/driftingly/rector-laravel/src',
    __DIR__ . '/../vendor/rector/rector-symfony',
    __DIR__ . '/../vendor/rector/rector-downgrade-php',
]);

$outputPrinter = new OutputPrinter(new OutputColorizer());
$outputPrinter->writeln(sprintf('<fg=green>Found Rector %d rules</>', count($rectorClasses)));

$rectorSeFinder = new RectorSetFilesFinder();

$rectorSetFiles = $rectorSeFinder->find([
    __DIR__ . '/../config/set',
    __DIR__ . '/../vendor/rector/rector-symfony/config/sets',
    __DIR__ . '/../vendor/rector/rector-doctrine/config/sets',
    __DIR__ . '/../vendor/rector/rector-phpunit/config/sets',
    __DIR__ . '/../vendor/rector/rector-pest/config/sets',
    __DIR__ . '/../vendor/driftingly/rector-laravel/config/sets',
    __DIR__ . '/../vendor/rector/rector-downgrade-php/config/set',
]);

$outputPrinter->writeln(sprintf('<fg=green>Found %d sets</>', count($rectorSetFiles)));

$usedRectorClassResolver = new UsedRectorClassResolver();
$usedRectorRules = $usedRectorClassResolver->resolve($rectorSetFiles);

$outputPrinter->newline();
$outputPrinter->writeln(sprintf('<fg=yellow>Found %d used Rector rules in sets</>', count($usedRectorRules)));

$unusedRectorRules = array_diff($rectorClasses, $usedRectorRules);

// configurable rules require own configuration, without it they do nothing - they can never be part of a set
$configurableRectorRules = array_filter(
    $unusedRectorRules,
    static fn (string $rectorClass): bool => is_a($rectorClass, ConfigurableRectorInterface::class, true)
);

$unusedRectorRules = array_diff($unusedRectorRules, $configurableRectorRules);

// deprecated rules are intentionally kept out of sets
$deprecatedRectorRules = array_filter(
    $unusedRectorRules,
    static fn (string $rectorClass): bool => is_a($rectorClass, DeprecatedInterface::class, true)
);

$unusedRectorRules = array_diff($unusedRectorRules, $deprecatedRectorRules);

$outputPrinter->newline();
$outputPrinter->listing($unusedRectorRules);

$outputPrinter->writeln(
    sprintf('<fg=yellow;options=bold>Found %d Rector rules not in any set</>', count($unusedRectorRules))
);
$outputPrinter->writeln(
    sprintf('<fg=green>Skipped %d configurable Rector rules</>', count($configurableRectorRules))
);
$outputPrinter->writeln(
    sprintf('<fg=green>Skipped %d deprecated Rector rules</>', count($deprecatedRectorRules))
);
$outputPrinter->newline();
