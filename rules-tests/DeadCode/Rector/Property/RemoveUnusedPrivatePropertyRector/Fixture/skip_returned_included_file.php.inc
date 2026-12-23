<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class SkipReturnedIncludedFile
{
    private string $title = '';

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function render(): string
    {
        return require __DIR__ . '/template.php';
    }
}
