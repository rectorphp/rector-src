<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\DocblockVarFromParamDocblockInConstructorRector\Fixture;

final class SkipAssignedInOtherMethod
{
    private array $items;

    /**
     * @param string[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * @param int[] $numbers
     */
    public function set(array $numbers): void
    {
        $this->items = $numbers;
    }
}
