<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

interface SomeInterface
{
    public function filter(?callable $callback = null): SomeInterface;

    public function find(string $name): ?SomeInterface;
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

interface SomeInterface
{
    public function filter(?callable $callback = null): self;

    public function find(string $name): ?self;
}

?>
