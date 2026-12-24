<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class SkipNativeStatic
{
    /**
     * @return static
     */
    public function with(): static
    {
        return clone $this;
    }
}
