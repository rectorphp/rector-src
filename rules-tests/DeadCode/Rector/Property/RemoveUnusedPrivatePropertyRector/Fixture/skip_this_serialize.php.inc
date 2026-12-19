<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipThisSerialize
{
    private $title = null;

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function run()
    {
        return serialize($this);
    }
}
