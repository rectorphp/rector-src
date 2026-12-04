<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use PHPUnit\Framework\TestCase;

final class SkipDocblockOnlyArrayValue extends TestCase
{
    /**
     * @dataProvider provideData()
     */
    public function test($name)
    {
    }

    public static function provideData()
    {
        return [
            [self::getName()],
        ];
    }

    /**
     * @return string
     */
    private static function getName()
    {
        return 'some';
    }
}
