<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class SkipReturnThis
{
    /**
     * @return $this
     */
    public function with(): self
    {
        return $this;
    }
}
