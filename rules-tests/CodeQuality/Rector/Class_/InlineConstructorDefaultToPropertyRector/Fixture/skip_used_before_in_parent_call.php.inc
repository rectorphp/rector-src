<?php

namespace Rector\Tests\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector\Fixture;

abstract class ParentWithLoad
{
    protected $items;

    protected function load()
    {
        $this->items = ['loaded'];
    }
}

final class SkipUsedBeforeInParentCall extends ParentWithLoad
{
    protected $items;

    public function __construct()
    {
        parent::load();
        $this->items = [];
    }
}
