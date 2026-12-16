<?php

namespace Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Fixture;

use Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source\SomeParentWithAttributedMethod;

final class SkipAttributedParentMethod extends SomeParentWithAttributedMethod
{
    public function run(int $amount): int
    {
        return parent::run($amount);
    }
}
