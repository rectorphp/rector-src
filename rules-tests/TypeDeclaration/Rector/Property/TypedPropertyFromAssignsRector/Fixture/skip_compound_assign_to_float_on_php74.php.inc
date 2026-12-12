<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

final class SkipCompoundAssignToFloatOnPhp74
{
    private $total = 0;

    public function add(float $price)
    {
        $this->total += $price;
    }
}
