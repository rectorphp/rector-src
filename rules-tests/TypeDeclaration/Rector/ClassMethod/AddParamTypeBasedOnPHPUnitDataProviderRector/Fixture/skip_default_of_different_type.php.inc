<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SkipDefaultOfDifferentType extends TestCase
{
    #[DataProvider('provideData')]
    public function test($value = false)
    {
    }

    public static function provideData()
    {
        yield ['first'];
        yield ['second'];
    }
}
