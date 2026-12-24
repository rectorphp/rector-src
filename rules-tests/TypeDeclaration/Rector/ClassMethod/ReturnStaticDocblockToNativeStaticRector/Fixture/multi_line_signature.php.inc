<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class MultiLineSignature
{
    /**
     * @return static
     */
    public function with(
        string $name,
        int $age
    ): self {
        return clone $this;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnStaticDocblockToNativeStaticRector\Fixture;

final class MultiLineSignature
{
    public function with(
        string $name,
        int $age
    ): static {
        return clone $this;
    }
}

?>
