<?php

namespace Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\Fixture;

final class GlobalConstantFuncCall
{
    private const string UNUSED = 'unused';

    public function getEndOfLine(): string
    {
        return constant('PHP_EOL');
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\Fixture;

final class GlobalConstantFuncCall
{
    public function getEndOfLine(): string
    {
        return constant('PHP_EOL');
    }
}

?>
