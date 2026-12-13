<?php

namespace Rector\Tests\DeadCode\Rector\BooleanAnd\RemoveAndTrueRector\Fixture;

final class CastNonBool
{
    /**
     * @param mixed $id
     */
    public function isValid($id): bool
    {
        return $id && true;
    }

    public function isActive(bool $isActive): bool
    {
        return $isActive && true;
    }

    public function hasItems(array $items, ?string $name): array
    {
        return [true && $items, ($name ?? '') && true];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\BooleanAnd\RemoveAndTrueRector\Fixture;

final class CastNonBool
{
    /**
     * @param mixed $id
     */
    public function isValid($id): bool
    {
        return (bool) $id;
    }

    public function isActive(bool $isActive): bool
    {
        return $isActive;
    }

    public function hasItems(array $items, ?string $name): array
    {
        return [(bool) $items, (bool) ($name ?? '')];
    }
}

?>
