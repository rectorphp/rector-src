<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use Iterator;
use PHPUnit\Framework\TestCase;

final class SkipDocblockOnlyYieldValue extends TestCase
{
    /**
     * @dataProvider provideData()
     */
    public function test($name)
    {
    }

    public function provideData(): Iterator
    {
        yield [$this->getName()];
    }

    /**
     * @return string
     */
    private function getName()
    {
        return 'some';
    }
}
