<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

interface WhitespacesAwareInterface
{
}

abstract class SkipCallOnThisNarrowedToInterface
{
    protected ?string $indent = null;

    public function __construct()
    {
        if ($this instanceof WhitespacesAwareInterface) {
            $this->indent = $this->getDefaultIndent();
        }
    }

    private function getDefaultIndent(): string
    {
        return '    ';
    }
}
