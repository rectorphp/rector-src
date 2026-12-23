<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipNonPrivateProperty
{
    public ?array $decoded = null;

    protected $items;

    public function run()
    {
        // another file can unset() them, e.g. unset($node->decoded)
        isset($this->decoded);
        isset($this->items);
    }
}
