<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector\Fixture;

final class SkipCompoundAssignToFloat
{
    private $total;

    public function __construct(int $total)
    {
        $this->total = $total;
    }

    public function add(float $price)
    {
        $this->total += $price;
    }
}
