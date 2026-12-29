<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DefaultOfSameType extends TestCase
{
    #[DataProvider('provideData')]
    public function test($value = 'default', $ratio = 1)
    {
    }

    public static function provideData()
    {
        yield ['first', 1.5];
        yield ['second', 2.5];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DefaultOfSameType extends TestCase
{
    #[DataProvider('provideData')]
    public function test(string $value = 'default', float $ratio = 1)
    {
    }

    public static function provideData()
    {
        yield ['first', 1.5];
        yield ['second', 2.5];
    }
}

?>
