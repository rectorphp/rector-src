<?php

namespace Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Fixture;

use Rector\Tests\Arguments\Rector\ClassMethod\ArgumentAdderRector\Source\SomeContainerBuilder;

class SkipAlreadyAddedWithAttributeAndSameType extends SomeContainerBuilder
{
    public function checkPostAuth(
        $user,
        #[\SensitiveParameter]
        \Illuminate\Http\Illuminate\Http|null $token = null,
    ) {
    }
}
