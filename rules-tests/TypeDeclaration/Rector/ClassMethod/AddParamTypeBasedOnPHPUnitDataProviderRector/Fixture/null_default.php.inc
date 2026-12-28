<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NullDefault extends TestCase
{
    #[DataProvider('provideData')]
    public function test($color, $invalidName = null, $format = 'hex')
    {
    }

    public static function provideData(): Iterator
    {
        yield ['red'];
        yield ['blue', 'name', 'rgb'];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Fixture;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NullDefault extends TestCase
{
    #[DataProvider('provideData')]
    public function test(string $color, ?string $invalidName = null, string $format = 'hex')
    {
    }

    public static function provideData(): Iterator
    {
        yield ['red'];
        yield ['blue', 'name', 'rgb'];
    }
}

?>
