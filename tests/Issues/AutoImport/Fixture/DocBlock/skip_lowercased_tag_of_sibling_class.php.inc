<?php

namespace Rector\Tests\Issues\AutoImport\Fixture\DocBlock;

class Event
{
}

abstract class SkipLowercasedTagOfSiblingClass
{
    /**
     * @event Event The event that is triggered when defining the value.
     * @since 5.3.0
     */
    public const EVENT_DEFINE = 'define';

    /**
     * @event Event The event that is triggered after init.
     */
    public const EVENT_INIT = 'init';
}
