<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector\Fixture;

final class SkipUsedInIncludedFile
{
    public function __construct(
        private string $title
    ) {
    }

    public function render(): string
    {
        ob_start();
        require __DIR__ . '/template.php';

        return (string) ob_get_clean();
    }
}
