<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignStaticProperty
{
    private static $sum = 0;

    public static function add()
    {
        self::$sum += 0.5;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\FixtureComplexTypes;

final class CompoundAssignStaticProperty
{
    private static int|float $sum = 0;

    public static function add()
    {
        self::$sum += 0.5;
    }
}

?>
