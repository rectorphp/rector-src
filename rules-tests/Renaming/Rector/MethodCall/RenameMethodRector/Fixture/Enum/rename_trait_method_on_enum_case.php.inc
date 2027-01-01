<?php

namespace Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Fixture\Enum;

use Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Source\SomeTrait;

enum RenameTraitMethodOnEnumCase
{
    use SomeTrait;

    case FIRST;

    public function run(self $case)
    {
        self::FIRST->_test();
        $case->_test();
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Fixture\Enum;

use Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Source\SomeTrait;

enum RenameTraitMethodOnEnumCase
{
    use SomeTrait;

    case FIRST;

    public function run(self $case)
    {
        self::FIRST->test();
        $case->test();
    }
}

?>
