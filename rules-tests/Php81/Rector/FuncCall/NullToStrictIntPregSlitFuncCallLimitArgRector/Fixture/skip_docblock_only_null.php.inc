<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictIntPregSlitFuncCallLimitArgRector\Fixture;

final class SkipDocblockOnlyNull
{
    public function run(array $items)
    {
        return preg_split("#,#", implode(",", $items), $this->resolveLimit());
    }

    /**
     * @return null
     */
    private function resolveLimit()
    {
        return $_GET["limit"] ?? null;
    }
}
