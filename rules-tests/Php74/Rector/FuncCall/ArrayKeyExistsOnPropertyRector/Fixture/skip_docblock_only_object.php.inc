<?php

namespace Rector\Tests\Php74\Rector\FuncCall\ArrayKeyExistsOnPropertyRector\Fixture;

final class SkipDocblockOnlyObject
{
    /**
     * @param \stdClass $value
     */
    public function run($value)
    {
        return array_key_exists('key', $value);
    }
}
