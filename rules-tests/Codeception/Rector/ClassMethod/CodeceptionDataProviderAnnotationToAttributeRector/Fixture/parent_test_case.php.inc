<?php

namespace Rector\Tests\Codeception\Rector\ClassMethod\CodeceptionDataProviderAnnotationToAttributeRector\Fixture;

use Rector\Tests\Codeception\Rector\ClassMethod\CodeceptionDataProviderAnnotationToAttributeRector\Source\ProjectTestCase;

final class ParentTestCase extends ProjectTestCase
{
    /**
     * @dataProvider provideData
     * @dataProvider Tests\Foo\ExternalProvider::barProvider
     * @throws \Exception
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

namespace Rector\Tests\Codeception\Rector\ClassMethod\CodeceptionDataProviderAnnotationToAttributeRector\Fixture;

use Rector\Tests\Codeception\Rector\ClassMethod\CodeceptionDataProviderAnnotationToAttributeRector\Source\ProjectTestCase;

final class ParentTestCase extends ProjectTestCase
{
    /**
     * @throws \Exception
     */
    #[\Codeception\Attribute\DataProvider('provideData')]
    #[\Codeception\Attribute\DataProvider('Tests\Foo\ExternalProvider::barProvider')]
    public function test(string $value): void
    {
    }

    public static function provideData(): array
    {
        return [['foo']];
    }
}

?>
