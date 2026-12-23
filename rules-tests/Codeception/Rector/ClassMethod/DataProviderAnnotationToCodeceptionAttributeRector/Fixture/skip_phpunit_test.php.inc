<?php

namespace Rector\Tests\Codeception\Rector\ClassMethod\DataProviderAnnotationToCodeceptionAttributeRector\Fixture;

use PHPUnit\Framework\TestCase;

final class SkipPHPUnitTest extends TestCase
{
    /**
     * @dataProvider provideData
     */
    public function test(string $value): void
    {
    }

    public static function provideData(): array
    {
        return [['foo']];
    }
}
