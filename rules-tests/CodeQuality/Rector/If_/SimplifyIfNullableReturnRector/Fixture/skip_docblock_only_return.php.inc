<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfNullableReturnRector\Fixture;

final class SkipDocblockOnlyReturn
{
    /**
     * @return \stdClass|null
     */
    private function bar()
    {
        if (rand(0, 1)) {
            return new \stdClass;
        }

        return null;
    }

    public function run()
    {
        $value = $this->bar();
        if (! $value instanceof \stdClass) {
            return null;
        }

        return $value;
    }
}
