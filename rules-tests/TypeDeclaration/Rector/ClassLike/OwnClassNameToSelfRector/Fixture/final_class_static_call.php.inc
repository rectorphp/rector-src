<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

final class FinalClassStaticCall
{
    public static function create(): object
    {
        return new FinalClassStaticCall();
    }

    public function run(): object
    {
        return FinalClassStaticCall::create();
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

final class FinalClassStaticCall
{
    public static function create(): object
    {
        return new self();
    }

    public function run(): object
    {
        return self::create();
    }
}

?>
