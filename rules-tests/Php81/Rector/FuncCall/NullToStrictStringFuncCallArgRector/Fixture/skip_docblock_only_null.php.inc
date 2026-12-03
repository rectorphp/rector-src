<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector\Fixture;

final class SkipDocblockOnlyNull
{
    public function run(array $items)
    {
        return strlen($this->resolveValue()) + count($items);
    }

    /**
     * @return null
     */
    private function resolveValue()
    {
        return $_GET['value'] ?? null;
    }
}
