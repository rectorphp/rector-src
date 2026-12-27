<?php

declare(strict_types=1);

use Entropy\Console\Output\OutputColorizer;
use Entropy\Console\Output\OutputPrinter;
use Rector\Config\RectorConfig;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Configuration\RectorConfigBuilder;
use Rector\Php80\ValueObject\AnnotationToAttribute;
use Rector\VersionBonding\ValueObject\ComposerBoundRuleConfiguration;

require __DIR__ . '/../vendor/autoload.php';

// verifies every rule and configuration loaded by withAttributesSets() args is loaded by withComposerBased() args as well

/**
 * @return array<string, string[]> set files by argument name
 */
$resolveSetFilesByArgument = static function (string $methodName): array {
    $setFilesByArgument = [];

    foreach (new ReflectionMethod(RectorConfigBuilder::class, $methodName)->getParameters() as $reflectionParameter) {
        $argumentName = $reflectionParameter->getName();

        // shortcut for all the other args
        if ($argumentName === 'all') {
            continue;
        }

        $rectorConfigBuilder = new RectorConfigBuilder();
        $rectorConfigBuilder->{$methodName}(...[
            $argumentName => true,
        ]);

        $setFilesByArgument[$argumentName] = new ReflectionProperty($rectorConfigBuilder, 'sets')->getValue(
            $rectorConfigBuilder
        );
    }

    return $setFilesByArgument;
};

/**
 * @param string[] $setFiles
 * @return string[] rules and their single configuration items, regardless of the package version they are bound to
 */
$resolveSetItems = static function (array $setFiles): array {
    // the parameter provider is static, start from scratch
    SimpleParameterProvider::setParameter(Option::COMPOSER_BOUND_RULE_CONFIGURATIONS, []);

    $rectorConfig = new RectorConfig();
    $rectorConfig->sets($setFiles);

    $configurations = [];
    foreach ($rectorConfig->getRuleConfigurations() as $rectorClass => $configuration) {
        $configurations[] = [$rectorClass, $configuration];
    }

    // includes the inactive ones, as their package is not installed here
    foreach (SimpleParameterProvider::provideArrayParameter(
        Option::COMPOSER_BOUND_RULE_CONFIGURATIONS
    ) as $composerBoundRuleConfiguration) {
        if ($composerBoundRuleConfiguration instanceof ComposerBoundRuleConfiguration) {
            $configurations[] = [
                $composerBoundRuleConfiguration->getRectorClass(),
                $composerBoundRuleConfiguration->getConfiguration(),
            ];
        }
    }

    // configured rules are compared by their configuration items, not by the class shared across sets
    $setItems = array_diff($rectorConfig->getMainRectorClasses(), array_column($configurations, 0));

    foreach ($configurations as [$rectorClass, $configuration]) {
        foreach ($configuration as $key => $value) {
            if ($value instanceof AnnotationToAttribute) {
                // the attribute class falls back to the tag, compare the resolved value
                $value = [
                    $value->getTag(),
                    $value->getAttributeClass(),
                    $value->getClassReferenceFields(),
                    $value->getUseValueAsAttributeArgument(),
                ];
            }

            $printedKey = is_string($key) ? $key . ' => ' : '';
            $printedValue = is_object($value) ? serialize($value) : json_encode(
                $value,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES
            );
            $setItems[] = $rectorClass . ' ' . $printedKey . $printedValue;
        }
    }

    return array_values(array_unique($setItems));
};

$outputPrinter = new OutputPrinter(new OutputColorizer());

$composerBasedItems = array_map($resolveSetItems, $resolveSetFilesByArgument('withComposerBased'));
$isMissing = false;

foreach ($resolveSetFilesByArgument('withAttributesSets') as $argumentName => $setFiles) {
    if ($setFiles === []) {
        $outputPrinter->writeln(sprintf('<fg=yellow>%s</>: loads no set, skipped', $argumentName));
        continue;
    }

    $attributeItems = $resolveSetItems($setFiles);

    $coveringItems = array_filter(
        $composerBasedItems,
        static fn (array $items): bool => array_intersect($attributeItems, $items) !== []
    );
    $missingItems = array_diff($attributeItems, ...array_values($coveringItems));

    if ($missingItems === []) {
        $outputPrinter->writeln(sprintf(
            '<fg=green>%s</>: all %d items found in withComposerBased(%s)',
            $argumentName,
            count($attributeItems),
            implode(', ', array_keys($coveringItems))
        ));
        continue;
    }

    $isMissing = true;

    $outputPrinter->writeln(sprintf(
        '<fg=red>%s</>: %d of %d items missing in withComposerBased()',
        $argumentName,
        count($missingItems),
        count($attributeItems)
    ));
    $outputPrinter->listing($missingItems);
}

exit((int) $isMissing);
