<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ClassInTestWithAndDataProvider extends TestCase
{
    #[TestWith(['value', 'Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass failed'])]
    public function test(string $value, string $message)
    {
    }

    #[DataProvider('provideData')]
    public function testProvided(string $message)
    {
    }

    public static function provideData(): \Iterator
    {
        yield 'first case' => ['Is Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass'];
        yield ['In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass' . PHP_EOL];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ClassInTestWithAndDataProvider extends TestCase
{
    #[TestWith(['value', \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . ' failed'])]
    public function test(string $value, string $message)
    {
    }

    #[DataProvider('provideData')]
    public function testProvided(string $message)
    {
    }

    public static function provideData(): \Iterator
    {
        yield 'first case' => ['Is ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class];
        yield ['In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . PHP_EOL];
    }
}

?>
