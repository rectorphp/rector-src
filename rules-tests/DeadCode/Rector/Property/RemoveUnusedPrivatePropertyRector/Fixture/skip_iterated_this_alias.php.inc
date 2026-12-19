<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipIteratedThisAlias
{
    private $title = null;

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function run()
    {
        $self = $this;
        foreach ($self as $key => $value) {
            echo $key . $value;
        }
    }
}
