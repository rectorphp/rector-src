<?php

namespace Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Fixture;

use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeClass;
use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeContainerBuilder;

final class SkipAlreadyAddedSameType extends SomeContainerBuilder
{
    public function checkPostAuth($user, #[\SensitiveParameter] ?SomeClass $token = null)
    {
    }
}
