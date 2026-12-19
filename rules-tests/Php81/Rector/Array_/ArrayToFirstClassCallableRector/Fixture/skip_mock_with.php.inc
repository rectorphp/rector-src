<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipMockWith
{
    public function test($mock)
    {
        $mock->expects($this->once())->method('call')->with([$this, 'run']);
        $mock->shouldReceive('call')->once()->with([$this, 'run'], []);

        $mock->expects('call')->with([$this, 'run']);
        $mock->received('call')->times(1)->with([$this, 'run'], []);
    }

    public function run()
    {
    }
}
