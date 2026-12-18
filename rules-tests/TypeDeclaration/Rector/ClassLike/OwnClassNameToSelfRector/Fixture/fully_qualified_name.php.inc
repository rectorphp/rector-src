<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class FullyQualifiedName
{
    public function run(object $object): bool
    {
        return $object instanceof \Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture\FullyQualifiedName;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class FullyQualifiedName
{
    public function run(object $object): bool
    {
        return $object instanceof self;
    }
}

?>
