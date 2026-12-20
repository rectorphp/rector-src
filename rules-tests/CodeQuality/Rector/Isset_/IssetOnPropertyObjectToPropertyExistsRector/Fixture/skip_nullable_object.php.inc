<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipNullableObject
{
    private $name;

    private ?SkipNullableObject $child = null;

    public function hasChildName(): bool
    {
        return isset($this->child->name);
    }

    public function hasNoChildName(): bool
    {
        return ! isset($this->child->name);
    }

    public function hasUnknownProperty(?SkipNullableObject $object): bool
    {
        return isset($object->unknown);
    }
}
