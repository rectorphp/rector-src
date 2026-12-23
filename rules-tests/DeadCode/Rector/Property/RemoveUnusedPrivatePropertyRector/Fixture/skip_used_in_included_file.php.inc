<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipUsedInIncludedFile
{
    private string $title = '';

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function render(): string
    {
        ob_start();
        require __DIR__ . '/template.php';

        return (string) ob_get_clean();
    }
}
