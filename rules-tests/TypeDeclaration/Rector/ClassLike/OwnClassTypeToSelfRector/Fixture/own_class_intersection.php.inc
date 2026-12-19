<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class OwnClassIntersection
{
    public function run((OwnClassIntersection&\Countable)|null $value, OwnClassIntersection&\Countable $another): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector\Fixture;

class OwnClassIntersection
{
    public function run((self&\Countable)|null $value, self&\Countable $another): void
    {
    }
}

?>
