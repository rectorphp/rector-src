<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class SkipNullable
{
    /**
     * @return static|null
     */
    public function with(): ?self
    {
        return null;
    }

    /**
     * @return static
     */
    public function without(): ?self
    {
        return null;
    }

    /**
     * @return static|null
     */
    public function withUnion(): self
    {
        return clone $this;
    }
}
