<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanNot\SimplifyDeMorganBinaryRector\Fixture;

final class OneSideInversed
{
    public function run(bool $enabled, ?string $value)
    {
        return !($enabled || $value !== null);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanNot\SimplifyDeMorganBinaryRector\Fixture;

final class OneSideInversed
{
    public function run(bool $enabled, ?string $value)
    {
        return !$enabled && $value === null;
    }
}

?>
