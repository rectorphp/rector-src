<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\AnnotationToAttributeRector;
use Rector\Php80\ValueObject\AnnotationToAttribute;

return RectorConfig::configure()
    // step attributes were added in Behat 3.9
    ->withComposerBasedRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('Given', 'Behat\Step\Given', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('When', 'Behat\Step\When', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('Then', 'Behat\Step\Then', useValueAsAttributeArgument: true),
    ], 'behat/behat', '>=3.9')

    // feature, scenario and step hook attributes were added in Behat 3.10
    ->withComposerBasedRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('BeforeFeature', 'Behat\Hook\BeforeFeature', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('AfterFeature', 'Behat\Hook\AfterFeature', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('BeforeScenario', 'Behat\Hook\BeforeScenario', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('AfterScenario', 'Behat\Hook\AfterScenario', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('BeforeStep', 'Behat\Hook\BeforeStep', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('AfterStep', 'Behat\Hook\AfterStep', useValueAsAttributeArgument: true),
    ], 'behat/behat', '>=3.10')

    // suite hook attributes were added in Behat 3.16
    ->withComposerBasedRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('BeforeSuite', 'Behat\Hook\BeforeSuite', useValueAsAttributeArgument: true),
        new AnnotationToAttribute('AfterSuite', 'Behat\Hook\AfterSuite', useValueAsAttributeArgument: true),
    ], 'behat/behat', '>=3.16')

    // the transform attribute was added in Behat 3.17
    ->withComposerBasedRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('Transform', 'Behat\Transformation\Transform', useValueAsAttributeArgument: true),
    ], 'behat/behat', '>=3.17');
