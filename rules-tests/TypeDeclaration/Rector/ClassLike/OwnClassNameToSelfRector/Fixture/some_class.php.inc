<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SomeClass
{
    public const string NAME = 'name';

    private static int $count = 0;

    public function __construct()
    {
        ++SomeClass::$count;
    }

    public function merge(object $other): ?object
    {
        if (! $other instanceof SomeClass) {
            return null;
        }

        return new SomeClass();
    }

    public function names(string $name = SomeClass::NAME): array
    {
        return [$name, SomeClass::class, SomeClass::NAME];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector\Fixture;

class SomeClass
{
    public const string NAME = 'name';

    private static int $count = 0;

    public function __construct()
    {
        ++self::$count;
    }

    public function merge(object $other): ?object
    {
        if (! $other instanceof self) {
            return null;
        }

        return new self();
    }

    public function names(string $name = self::NAME): array
    {
        return [$name, self::class, self::NAME];
    }
}

?>
