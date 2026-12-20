<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepIssetOfUnsetProperty
{
    private $removed;

    private $kept;

    public function remove(): void
    {
        unset($this->removed);
    }

    public function hasBoth(): bool
    {
        return isset($this->removed, $this->kept);
    }

    public function hasNotBoth(): bool
    {
        return ! isset($this->removed, $this->kept);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepIssetOfUnsetProperty
{
    private $removed;

    private $kept;

    public function remove(): void
    {
        unset($this->removed);
    }

    public function hasBoth(): bool
    {
        return isset($this->removed) && $this->kept !== null;
    }

    public function hasNotBoth(): bool
    {
        return !isset($this->removed) || $this->kept === null;
    }
}

?>
