<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipReturnedIncludedFile
{
    public function render(): string
    {
        return require __DIR__ . '/template.php';
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value);
    }
}
