<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveStringCallableOnOtherClass
{
    public function run(array $values): array
    {
        return array_map('SomeOtherClass::process', $values);
    }

    private static function process($value)
    {
        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class RemoveStringCallableOnOtherClass
{
    public function run(array $values): array
    {
        return array_map('SomeOtherClass::process', $values);
    }
}

?>
