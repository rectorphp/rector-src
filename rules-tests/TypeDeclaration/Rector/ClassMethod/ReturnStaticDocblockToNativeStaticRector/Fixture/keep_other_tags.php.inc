<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class KeepOtherTags
{
    /**
     * @param string $name
     * @return static
     */
    public function with($name): self
    {
        return clone $this;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class KeepOtherTags
{
    /**
     * @param string $name
     */
    public function with($name): static
    {
        return clone $this;
    }
}

?>
