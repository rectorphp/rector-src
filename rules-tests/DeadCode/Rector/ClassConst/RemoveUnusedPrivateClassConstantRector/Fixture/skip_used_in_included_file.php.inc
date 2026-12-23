<?php

namespace Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\Fixture;

final class SkipUsedInIncludedFile
{
    private const string TITLE = 'title';

    public function render(): string
    {
        ob_start();
        require __DIR__ . '/template.php';

        return (string) ob_get_clean();
    }
}
