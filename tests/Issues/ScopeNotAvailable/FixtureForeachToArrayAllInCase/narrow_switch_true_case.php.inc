<?php

namespace Rector\Tests\Issues\ScopeNotAvailable\FixtureForeachToArrayAllInCase;

use Rector\Tests\Issues\ScopeNotAvailable\Source\NarrowChecker;

final class NarrowSwitchTrueCase
{
    public function run(object $checker, array $items): bool
    {
        switch (true) {
            case $checker instanceof NarrowChecker:
                foreach ($items as $item) {
                    if (!$checker->check($item)) {
                        return false;
                    }
                }
                return true;
            default:
                return false;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\ScopeNotAvailable\FixtureForeachToArrayAllInCase;

use Rector\Tests\Issues\ScopeNotAvailable\Source\NarrowChecker;

final class NarrowSwitchTrueCase
{
    public function run(object $checker, array $items): bool
    {
        switch (true) {
            case $checker instanceof NarrowChecker:
                return array_all($items, fn($item) => $checker->isValid($item));
            default:
                return false;
        }
    }
}

?>
