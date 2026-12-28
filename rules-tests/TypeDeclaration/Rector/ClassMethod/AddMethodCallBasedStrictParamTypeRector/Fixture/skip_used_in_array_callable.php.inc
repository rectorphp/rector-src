<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddMethodCallBasedStrictParamTypeRector\Fixture;

final class SkipUsedInArrayCallable
{
    public function run(string $name, array $items)
    {
        $this->clean($name);

        array_walk_recursive($items, [$this, 'clean']);
    }

    private function clean($value)
    {
        return is_string($value) ? trim($value) : $value;
    }
}
