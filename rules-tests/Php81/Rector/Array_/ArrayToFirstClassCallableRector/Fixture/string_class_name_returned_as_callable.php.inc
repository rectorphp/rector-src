<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class StringClassNameReturnedAsCallable
{
    public function provide(): callable
    {
        return ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable', 'show'];
    }

    public function provideNullable(): ?callable
    {
        return ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable', 'show'];
    }

    public function provideInArrowFunction(): \Closure
    {
        return fn (): callable => ['Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable', 'show'];
    }

    public static function show(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class StringClassNameReturnedAsCallable
{
    public function provide(): callable
    {
        return \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable::show(...);
    }

    public function provideNullable(): ?callable
    {
        return \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable::show(...);
    }

    public function provideInArrowFunction(): \Closure
    {
        return fn (): callable => \Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture\StringClassNameReturnedAsCallable::show(...);
    }

    public static function show(): void
    {
    }
}

?>
