<?php

namespace Rector\Tests\Codeception\Rector\ClassMethod\DataProviderAnnotationToCodeceptionAttributeRector\Fixture;

use Codeception\Test\Unit;

final class SomeTest extends Unit
{
    /**
     * @dataProvider provideData()
     */
    public function test(string $value): void
    {
    }

    public static function provideData(): array
    {
        return [['foo']];
    }
}

?>
-----
<?php

namespace Rector\Tests\Codeception\Rector\ClassMethod\DataProviderAnnotationToCodeceptionAttributeRector\Fixture;

use Codeception\Attribute\DataProvider;
use Codeception\Test\Unit;

final class SomeTest extends Unit
{
    #[DataProvider('provideData')]
    public function test(string $value): void
    {
    }

    public static function provideData(): array
    {
        return [['foo']];
    }
}

?>
