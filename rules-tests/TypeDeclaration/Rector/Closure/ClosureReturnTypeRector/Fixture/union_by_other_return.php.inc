<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class UnionByOtherReturn
{
    public function run(bool $flag)
    {
        return function () use ($flag) {
            if ($flag) {
                return [];
            }

            return $this->getName();
        };
    }

    private function getName(): string|array
    {
        return 'name';
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class UnionByOtherReturn
{
    public function run(bool $flag)
    {
        return function () use ($flag): array|string {
            if ($flag) {
                return [];
            }

            return $this->getName();
        };
    }

    private function getName(): string|array
    {
        return 'name';
    }
}

?>
