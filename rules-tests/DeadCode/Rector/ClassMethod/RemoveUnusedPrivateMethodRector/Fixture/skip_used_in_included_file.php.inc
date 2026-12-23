<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipUsedInIncludedFile
{
    public function render(): string
    {
        ob_start();
        require __DIR__ . '/template.php';

        return (string) ob_get_clean();
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value);
    }
}
