<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SomeClass
{
    private SomeClass $first;

    private ?SomeClass $parent = null;

    public function __construct(private ?SomeClass $fallback = null)
    {
    }

    public function merge(SomeClass|array $spec, SomeClass ...$others): SomeClass
    {
        return $this;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class SomeClass
{
    private self $first;

    private ?self $parent = null;

    public function __construct(private ?self $fallback = null)
    {
    }

    public function merge(self|array $spec, self ...$others): self
    {
        return $this;
    }
}

?>
