<?php

namespace Rector\Tests\Issues\ScopeNotAvailable\FixtureForeachToArrayAllInCase;

final class Fixture
{
    public static function run(string $type, array $items): bool
    {
        switch ($type) {
            case 'all':
                foreach ($items as $item) {
                    if (!self::check($item)) {
                        return false;
                    }
                }
                return true;
            default:
                return false;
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

final class Fixture
{
    public static function run(string $type, array $items): bool
    {
        switch ($type) {
            case 'all':
                return array_all($items, fn($item) => self::check($item));
            default:
                return false;
        }
    }

    private static function check(mixed $item): bool
    {
        return $item !== null;
    }
}

?>
