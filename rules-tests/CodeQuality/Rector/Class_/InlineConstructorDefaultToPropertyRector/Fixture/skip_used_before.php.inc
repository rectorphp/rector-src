<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

final class SkipUsedBefore
{
    private $previousLevel;

    private $level = 5;

    private $items;

    private $name;

    public function __construct(string $name)
    {
        $this->previousLevel = $this->level;
        $this->level = 0;

        $this->name = $name;
        $this->name = 'reset';

        $this->load();
        $this->items = [];
    }

    private function load()
    {
        $this->items = ['loaded'];
    }
}
