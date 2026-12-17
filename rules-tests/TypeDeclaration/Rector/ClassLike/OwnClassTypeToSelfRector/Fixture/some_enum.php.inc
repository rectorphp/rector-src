<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

enum SomeEnum
{
    case One;

    public function next(SomeEnum $current): SomeEnum
    {
        return $current;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

enum SomeEnum
{
    case One;

    public function next(self $current): self
    {
        return $current;
    }
}

?>
