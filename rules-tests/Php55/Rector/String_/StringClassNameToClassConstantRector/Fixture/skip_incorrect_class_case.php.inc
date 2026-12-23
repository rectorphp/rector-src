<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class SkipIncorrectClassCase extends TestCase
{
    #[TestWith(['?Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\anotherClass'])]
    public function test(string $type)
    {
        $this->expectExceptionMessage('Unknown Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\anotherClass');

        return 'Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\ANOTHERCLASS';
    }

    #[DataProvider('provideData')]
    public function testProvided(string $type)
    {
    }

    public static function provideData(): \Iterator
    {
        yield ['?Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\anotherClass'];
        yield ['Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\anotherClass::run'];
    }
}
