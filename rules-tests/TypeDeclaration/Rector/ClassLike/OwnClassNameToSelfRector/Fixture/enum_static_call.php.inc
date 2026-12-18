<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

enum EnumStaticCall: string
{
    case One = 'one';

    public static function default(): object
    {
        return EnumStaticCall::from(EnumStaticCall::One->value);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

enum EnumStaticCall: string
{
    case One = 'one';

    public static function default(): object
    {
        return self::from(self::One->value);
    }
}

?>
