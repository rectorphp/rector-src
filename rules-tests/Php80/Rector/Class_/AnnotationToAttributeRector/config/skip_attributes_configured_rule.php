<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\AnnotationToAttributeRector;
use Rector\Php80\ValueObject\AnnotationToAttribute;
use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\NewName1;
use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\NewName2;

return RectorConfig::configure()
    ->withConfiguredRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('Doctrine\ORM\Mapping\Entity'),
        new AnnotationToAttribute('Doctrine\ORM\Mapping\ManyToMany'),
        new AnnotationToAttribute('OldName1', NewName1::class),
        new AnnotationToAttribute('OldName2', NewName2::class),
    ])
    // by attribute class, and by annotation class
    ->withSkip(attributes: ['Doctrine\ORM\Mapping\ManyToMany', 'OldName1']);
