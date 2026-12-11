<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SelfAssignAfterScalarCheck
{
    public function run(int|float|string|bool|null $value)
    {
        if ($value === null) {
            return 'null';
        } elseif (\is_bool($value)) {
            return 'bool';
        } elseif (\is_numeric($value)) {
            return 'numeric';
        } elseif (\is_scalar($value)) {
            $value = (string) $value;
        }

        return $value;
    }

    public function typed(string $value)
    {
        $value = (string) $value;

        $another = (string) $value;

        return $value . $another;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SelfAssignAfterScalarCheck
{
    public function run(int|float|string|bool|null $value)
    {
        if ($value === null) {
            return 'null';
        } elseif (\is_bool($value)) {
            return 'bool';
        } elseif (\is_numeric($value)) {
            return 'numeric';
        } elseif (\is_scalar($value)) {
        }

        return $value;
    }

    public function typed(string $value)
    {
        $another = $value;

        return $value . $another;
    }
}

?>
