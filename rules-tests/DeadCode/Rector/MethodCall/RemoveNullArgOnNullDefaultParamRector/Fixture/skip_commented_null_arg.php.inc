<?php

namespace Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector\Fixture;

use Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector\Source\SomeExternalClass;

final class SkipCommentedNullArg
{
    public function run()
    {
        $object = new SomeExternalClass(
            'John',
            null, // the comment explains why null is passed
        );

        $object = new SomeExternalClass(
            'John',
            /* why null */ null
        );
    }
}
