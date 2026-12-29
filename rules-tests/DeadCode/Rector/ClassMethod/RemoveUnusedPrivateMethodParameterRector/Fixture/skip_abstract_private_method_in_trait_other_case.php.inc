<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

trait FormatsValueOtherCase
{
    abstract private function Format(string $value, int $width): string;

    public function show(string $value): string
    {
        return $this->format($value, 10);
    }
}

final class SkipAbstractPrivateMethodInTraitOtherCase
{
    use FormatsValueOtherCase;

    private function format(string $value, int $width): string
    {
        return $value;
    }
}

?>
