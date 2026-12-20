<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepIssetOfOtherExpressions
{
    private $pendingKey;

    private array $conditionMap = [];

    private string $name;

    public function hasCondition(): bool
    {
        return isset($this->pendingKey, $this->conditionMap[$this->pendingKey]);
    }

    public function hasNoCondition(): bool
    {
        return ! isset($this->pendingKey, $this->conditionMap[$this->pendingKey]);
    }

    public function hasName(): bool
    {
        return isset($this->name, $this->pendingKey);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

final class KeepIssetOfOtherExpressions
{
    private $pendingKey;

    private array $conditionMap = [];

    private string $name;

    public function hasCondition(): bool
    {
        return $this->pendingKey !== null && isset($this->conditionMap[$this->pendingKey]);
    }

    public function hasNoCondition(): bool
    {
        return $this->pendingKey === null || !isset($this->conditionMap[$this->pendingKey]);
    }

    public function hasName(): bool
    {
        return isset($this->name) && $this->pendingKey !== null;
    }
}

?>
