<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipStringClassNameReturnedAsData
{
    public function provide(): array|callable
    {
        return ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameReturnedAsData', 'show'];
    }

    public function provideUntyped()
    {
        return ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameReturnedAsData', 'show'];
    }

    public function provideWithInnerArray(): callable
    {
        $inner = function () {
            return ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameReturnedAsData', 'show'];
        };

        return $inner;
    }

    public static function show(): void
    {
    }
}
