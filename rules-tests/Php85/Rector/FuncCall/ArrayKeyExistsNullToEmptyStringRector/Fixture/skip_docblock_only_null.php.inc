<?php

namespace Rector\Tests\Php85\Rector\FuncCall\ArrayKeyExistsNullToEmptyStringRector\Fixture;

final class SkipDocblockOnlyNull
{
    public function run(array $items)
    {
        return array_key_exists($this->resolveValue(), $items);
    }

    /**
     * @return null
     */
    private function resolveValue()
    {
        return $_GET['value'] ?? null;
    }
}
