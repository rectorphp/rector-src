<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipIteratedThisClone
{
    private $title = null;

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function run()
    {
        foreach (clone $this as $key => $value) {
            echo $key . $value;
        }
    }
}
