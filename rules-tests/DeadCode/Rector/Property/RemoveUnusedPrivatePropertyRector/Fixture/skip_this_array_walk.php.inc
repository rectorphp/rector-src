<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipThisArrayWalk
{
    private $title = null;

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function run()
    {
        array_walk($this, function ($value, $key) {
            echo $key . $value;
        });
    }
}
