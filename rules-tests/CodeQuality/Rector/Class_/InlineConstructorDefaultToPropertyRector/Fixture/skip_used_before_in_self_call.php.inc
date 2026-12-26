<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class SkipUsedBeforeInSelfCall
{
    private $items;

    public function __construct()
    {
        self::load();
        $this->items = [];
    }

    private function load()
    {
        $this->items = ['loaded'];
    }
}
