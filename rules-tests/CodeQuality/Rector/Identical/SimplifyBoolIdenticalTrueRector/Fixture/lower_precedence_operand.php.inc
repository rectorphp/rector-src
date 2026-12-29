<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\SimplifyBoolIdenticalTrueRector\Fixture;

final class LowerPrecedenceOperand
{
    public function run(bool $isAdmin, bool $isOwner, bool $isActive): bool
    {
        if (($isAdmin || $isOwner) === true && $isActive) {
            return true;
        }

        return $isActive && ($isAdmin || $isOwner) !== false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\SimplifyBoolIdenticalTrueRector\Fixture;

final class LowerPrecedenceOperand
{
    public function run(bool $isAdmin, bool $isOwner, bool $isActive): bool
    {
        if (($isAdmin || $isOwner) && $isActive) {
            return true;
        }

        return $isActive && ($isAdmin || $isOwner);
    }
}

?>
