<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class StrReplaceInArrayMap
{
    public function run()
    {
        return array_map(fn ($name) => str_replace('a', 'b', $name), ['first', 'second']);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class StrReplaceInArrayMap
{
    public function run()
    {
        return array_map(fn ($name): string => str_replace('a', 'b', $name), ['first', 'second']);
    }
}

?>
