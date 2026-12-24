<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\AnnotationToAttributeRector;
use Rector\Php80\ValueObject\AnnotationToAttribute;

return RectorConfig::configure()
    ->withConfiguredRule(AnnotationToAttributeRector::class, [
        new AnnotationToAttribute('Doctrine\ORM\Mapping\Entity'),
        new AnnotationToAttribute('Doctrine\ORM\Mapping\ManyToMany'),
    ])
    ->withSkip(attributes: ['Doctrine\ORM\Mapping\ManyToMany']);
