<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ClosureCalledWithArray
{
    public function run(): void
    {
        $resolve = function ($item) {
            return $item['name'];
        };

        $resolve(['name' => 'Tom']);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ClosureCalledWithArray
{
    public function run(): void
    {
        $resolve = function (array $item) {
            return $item['name'];
        };

        $resolve(['name' => 'Tom']);
    }
}

?>
