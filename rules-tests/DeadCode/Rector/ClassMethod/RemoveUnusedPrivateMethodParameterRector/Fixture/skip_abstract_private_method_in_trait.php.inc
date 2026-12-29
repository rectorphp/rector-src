<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

trait FormatsValue
{
    abstract private function format(string $value, int $width): string;

    public function show(string $value): string
    {
        return $this->format($value, 10);
    }
}

final class SkipAbstractPrivateMethodInTrait
{
    use FormatsValue;

    private function format(string $value, int $width): string
    {
        return $value;
    }
}

?>
