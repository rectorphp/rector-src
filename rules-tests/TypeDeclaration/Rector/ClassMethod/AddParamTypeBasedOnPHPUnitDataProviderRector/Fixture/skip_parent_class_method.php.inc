<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Source\AbstractParentTestCase;

final class SkipParentClassMethod extends AbstractParentTestCase
{
    #[DataProvider('provideData')]
    public function test($value)
    {
    }

    public static function provideData()
    {
        yield ['name'];
    }
}
