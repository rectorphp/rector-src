<?php

namespace Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Fixture;

use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeContainerBuilder;

final class KeepAttributeOnPartialParam extends SomeContainerBuilder
{
    public function checkPostAuth($user, #[\SensitiveParameter] $token)
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Fixture;

use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeClass;
use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeContainerBuilder;

final class KeepAttributeOnPartialParam extends SomeContainerBuilder
{
    public function checkPostAuth($user, #[\SensitiveParameter] ?SomeClass $token = null)
    {
    }
}

?>
