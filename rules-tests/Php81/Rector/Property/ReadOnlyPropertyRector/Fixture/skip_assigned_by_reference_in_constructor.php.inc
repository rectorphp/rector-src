<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipAssignedByReferenceInConstructor
{
    private int $total;

    public function __construct(int &$total)
    {
        $this->total = &$total;
    }

    public function getTotal(): int
    {
        return $this->total;
    }
}
