<?php

namespace Rector\Tests\Php55\Rector\Class_\ClassConstantToSelfClassRector\Fixture;

trait InTrait
{
    public function run()
    {
        return __CLASS__;
    }
}

final class InClosureAndConstant
{
    public const NAME = __CLASS__;

    private $name = __CLASS__;

    public function run($value = __CLASS__)
    {
        $object = new class {
            public function run()
            {
                return __CLASS__;
            }
        };

        return [
            function () {
                return __CLASS__;
            },
            static fn () => __CLASS__,
        ];
    }
}

enum InEnum
{
    public function run()
    {
        return __CLASS__;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\Class_\ClassConstantToSelfClassRector\Fixture;

trait InTrait
{
    public function run()
    {
        return self::class;
    }
}

final class InClosureAndConstant
{
    public const NAME = self::class;

    private $name = self::class;

    public function run($value = self::class)
    {
        $object = new class {
            public function run()
            {
                return self::class;
            }
        };

        return [
            function () {
                return self::class;
            },
            static fn () => self::class,
        ];
    }
}

enum InEnum
{
    public function run()
    {
        return self::class;
    }
}

?>
