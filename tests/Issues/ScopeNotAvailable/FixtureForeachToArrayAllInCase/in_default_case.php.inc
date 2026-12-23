<?php

namespace Rector\Tests\Issues\ScopeNotAvailable\FixtureForeachToArrayAllInCase;

final class InDefaultCase
{
    public static function run(string $type, array $items): bool
    {
        switch ($type) {
            case 'none':
                return false;
            default:
                foreach ($items as $item) {
                    if (!self::check($item)) {
                        return false;
                    }
                }
                return true;
        }
    }

    private static function check(mixed $item): bool
    {
        return $item !== null;
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\ScopeNotAvailable\FixtureForeachToArrayAllInCase;

final class InDefaultCase
{
    public static function run(string $type, array $items): bool
    {
        switch ($type) {
            case 'none':
                return false;
            default:
                return array_all($items, fn($item) => self::check($item));
        }
    }

    private static function check(mixed $item): bool
    {
        return $item !== null;
    }
}

?>
