<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider as Provider;
use PHPUnit\Framework\Attributes\TestWith as With;
use PHPUnit\Framework\TestCase;

final class AliasedTestWithAndDataProvider extends TestCase
{
    #[With(['value', 'Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass failed'])]
    public function test(string $value, string $message)
    {
    }

    #[Provider('provideData')]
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

use PHPUnit\Framework\Attributes\DataProvider as Provider;
use PHPUnit\Framework\Attributes\TestWith as With;
use PHPUnit\Framework\TestCase;
use Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass;

final class AliasedTestWithAndDataProvider extends TestCase
{
    #[With(['value', AnotherClass::class . ' failed'])]
    public function test(string $value, string $message)
    {
    }

    #[Provider('provideData')]
    public function testProvided(string $message)
    {
    }

    public static function provideData(): \Iterator
    {
        yield 'first case' => ['Is ' . AnotherClass::class];
        yield ['In ' . AnotherClass::class . PHP_EOL];
    }
}

?>
