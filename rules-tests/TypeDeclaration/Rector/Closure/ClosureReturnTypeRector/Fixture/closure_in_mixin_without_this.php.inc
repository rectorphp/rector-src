<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ClosureInMixinWithoutThis
{
    public function newClause(): \Closure
    {
        return function (string $table) {
            return new \ArrayObject([$table]);
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ClosureInMixinWithoutThis
{
    public function newClause(): \Closure
    {
        return function (string $table): \ArrayObject {
            return new \ArrayObject([$table]);
        };
    }
}

?>
