<?php

namespace Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Fixture\Enum;

use Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Source\DifferentInterface;

enum RenameEnumMethodFromInterface implements DifferentInterface
{
    case FIRST;

    public function renameMe(): int
    {
        return 1;
    }

    public function run(self $case): int
    {
        return self::FIRST->renameMe() + $this->renameMe() + $case->renameMe();
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Fixture\Enum;

use Rector\Tests\Renaming\Rector\MethodCall\RenameMethodRector\Source\DifferentInterface;

enum RenameEnumMethodFromInterface implements DifferentInterface
{
    case FIRST;

    public function toNewVersion(): int
    {
        return 1;
    }

    public function run(self $case): int
    {
        return self::FIRST->toNewVersion() + $this->toNewVersion() + $case->toNewVersion();
    }
}

?>
