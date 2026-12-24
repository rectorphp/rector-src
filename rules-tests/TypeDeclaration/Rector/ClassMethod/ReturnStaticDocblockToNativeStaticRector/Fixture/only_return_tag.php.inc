<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class OnlyReturnTag
{
    /**
     * @return static
     */
    public function with(): self
    {
        return clone $this;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class OnlyReturnTag
{
    public function with(): static
    {
        return clone $this;
    }
}

?>
