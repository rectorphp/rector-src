<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipReferencedByVariableInConstructor
{
    private int $total;

    public function __construct(int $total)
    {
        $this->total = $total;

        $reference = &$this->total;
        ++$reference;
    }

    public function getTotal(): int
    {
        return $this->total;
    }
}
