<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipPromotedMixedProperty
{
    public function __construct(
        private mixed $transformer
    ) {
    }

    public function run()
    {
        return isset($this->transformer);
    }
}
