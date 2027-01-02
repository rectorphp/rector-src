<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

final class SkipWithParent extends ParentClass
{
    public function run()
    {
    }

    public function trample()
    {
    }
}

class ParentClass
{
    public function run()
    {
        echo 'hi';
    }
}
