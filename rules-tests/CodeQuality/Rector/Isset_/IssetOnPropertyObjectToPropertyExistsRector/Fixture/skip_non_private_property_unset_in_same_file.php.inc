<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipNonPrivatePropertyUnsetInSameFile
{
    public ?array $decoded = null;

    public function run()
    {
        isset($this->decoded);
    }
}

final class UnsetDecodedOfItems
{
    public function run(array $list, int $i)
    {
        unset($list[$i]->decoded);
    }
}
