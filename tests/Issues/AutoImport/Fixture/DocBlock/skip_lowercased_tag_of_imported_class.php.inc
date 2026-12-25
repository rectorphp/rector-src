<?php

namespace Rector\Tests\Issues\AutoImport\Fixture\DocBlock;

use Rector\Tests\Issues\AutoImport\Source\Event;

abstract class SkipLowercasedTagOfImportedClass
{
    /**
     * @event Event The event that is triggered when defining the value.
     * @since 5.3.0
     */
    public const EVENT_DEFINE = 'define';
}
