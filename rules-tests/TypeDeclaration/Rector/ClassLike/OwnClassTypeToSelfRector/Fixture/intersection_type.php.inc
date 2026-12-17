<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class IntersectionType
{
    public function run((IntersectionType&\Countable)|null $value, IntersectionType&\Countable $another): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class IntersectionType
{
    public function run((self&\Countable)|null $value, self&\Countable $another): void
    {
    }
}

?>
