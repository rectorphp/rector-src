<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipUninitializedMixedProperty
{
    private mixed $transformer;

    public function run()
    {
        return isset($this->transformer);
    }
}
