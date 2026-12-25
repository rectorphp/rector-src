<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\RemoveReturnFromMagicSetRector\Fixture;

final class SkipAnotherMethod
{
    /**
     * @return $this
     */
    public function set(string $name, mixed $value)
    {
        return $this->addField($name, $value);
    }
}
