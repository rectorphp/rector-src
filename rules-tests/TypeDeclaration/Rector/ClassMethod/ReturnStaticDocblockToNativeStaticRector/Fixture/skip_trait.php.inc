<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

trait SkipTrait
{
    /**
     * @return static
     */
    public function with(): self
    {
        return clone $this;
    }
}
