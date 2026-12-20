<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveSameNameCallOnOtherClass
{
    public function run(\DateTime $dateTime): string
    {
        return $dateTime->format('Y');
    }

    private function format(): string
    {
        return 'unused';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveSameNameCallOnOtherClass
{
    public function run(\DateTime $dateTime): string
    {
        return $dateTime->format('Y');
    }
}

?>
