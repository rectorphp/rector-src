<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipStringClassNameAsData
{
    public function run(): array
    {
        $route = ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameAsData', 'show'];
        $this->addRoute(['\Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\SkipStringClassNameAsData', 'show']);

        return $route;
    }

    public static function show(): void
    {
    }

    private function addRoute(array|callable $route): void
    {
    }
}
