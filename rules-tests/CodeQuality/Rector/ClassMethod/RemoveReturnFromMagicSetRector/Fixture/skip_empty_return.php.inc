<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class SkipEmptyReturn
{
    public function __set(string $name, mixed $value)
    {
        if ($name === 'id') {
            return;
        }

        $this->data[$name] = $value;
    }
}
