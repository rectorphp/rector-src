<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class StrReplaceOnMixed
{
    public function run()
    {
        return fn ($name) => str_replace('a', 'b', $name);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class StrReplaceOnMixed
{
    public function run()
    {
        return fn ($name): array|string => str_replace('a', 'b', $name);
    }
}

?>
