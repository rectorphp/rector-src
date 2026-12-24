<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class SkipReturnStaticWithDescription
{
    /**
     * @return static the cloned instance
     */
    public function with(): self
    {
        return clone $this;
    }
}
