<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class SkipUnsetProperty
{
    private ?\stdClass $signer = null;

    private $name;

    public function reset(): void
    {
        unset($this->signer, $this->name);
    }

    public function run(): bool
    {
        return ! isset($this->signer) || isset($this->name);
    }
}
