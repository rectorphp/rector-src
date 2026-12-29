<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictStringReturnsRector\Fixture;

final class ReturnConcatFalsyChecked
{
    public function run($path = null)
    {
        if ($path) {
            $path = rtrim($path, '/') . '/';
        }

        return $path . 'file';
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictStringReturnsRector\Fixture;

final class ReturnConcatFalsyChecked
{
    public function run($path = null): string
    {
        if ($path) {
            $path = rtrim($path, '/') . '/';
        }

        return $path . 'file';
    }
}

?>
