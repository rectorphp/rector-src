<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\FixtureUnion;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NullDefaultUnion extends TestCase
{
    #[DataProvider('provideData')]
    public function test($color, $value = null)
    {
    }

    public static function provideData(): Iterator
    {
        yield ['red'];
        yield ['blue', 'name'];
        yield ['green', 5];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\FixtureUnion;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NullDefaultUnion extends TestCase
{
    #[DataProvider('provideData')]
    public function test(string $color, string|int|null $value = null)
    {
    }

    public static function provideData(): Iterator
    {
        yield ['red'];
        yield ['blue', 'name'];
        yield ['green', 5];
    }
}

?>
