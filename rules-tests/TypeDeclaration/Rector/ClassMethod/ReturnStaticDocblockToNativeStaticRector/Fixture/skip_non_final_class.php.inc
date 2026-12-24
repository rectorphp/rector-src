<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

class SkipNonFinalClass
{
    /**
     * @return static
     */
    public function with(): self
    {
        return clone $this;
    }
}
