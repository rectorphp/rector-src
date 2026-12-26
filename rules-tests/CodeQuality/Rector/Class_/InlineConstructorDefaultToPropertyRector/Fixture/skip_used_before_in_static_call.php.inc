<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class SkipUsedBeforeInStaticCall
{
    private $items;

    public function __construct()
    {
        static::load();
        $this->items = [];
    }

    private function load()
    {
        $this->items = ['loaded'];
    }
}
