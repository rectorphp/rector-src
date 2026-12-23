<?php

namespace Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\Fixture;

final class SkipReturnedIncludedFile
{
    private const string TITLE = 'title';

    public function render(): string
    {
        return require __DIR__ . '/template.php';
    }
}
