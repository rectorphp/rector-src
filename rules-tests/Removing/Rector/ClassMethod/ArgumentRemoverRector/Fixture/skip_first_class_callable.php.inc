<?php

namespace Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Fixture;

use Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Source\Persister;

final class SkipFirstClassCallable
{
    public function run(Persister $persister)
    {
        return $persister->flush(...);
    }
}
