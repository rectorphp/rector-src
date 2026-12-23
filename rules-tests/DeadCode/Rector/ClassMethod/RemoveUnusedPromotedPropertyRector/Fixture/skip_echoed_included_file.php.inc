<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector\Fixture;

final class SkipEchoedIncludedFile
{
    public function __construct(
        private string $title
    ) {
    }

    public function render(): void
    {
        echo include __DIR__ . '/template.php';
    }
}
