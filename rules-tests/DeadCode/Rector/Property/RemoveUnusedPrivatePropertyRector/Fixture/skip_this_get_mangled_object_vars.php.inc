<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipThisGetMangledObjectVars
{
    private $title = null;

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function run()
    {
        return get_mangled_object_vars($this);
    }
}
