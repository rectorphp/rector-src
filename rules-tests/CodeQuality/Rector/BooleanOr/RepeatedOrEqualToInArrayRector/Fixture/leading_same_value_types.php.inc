<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanOr\RepeatedOrEqualToInArrayRector\Fixture;

final class LeadingSameValueTypes
{
    public function run($value): bool
    {
        return $value === 'a' || $value === 'b' || $value === 'c' || $value === false;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\BooleanOr\RepeatedOrEqualToInArrayRector\Fixture;

final class LeadingSameValueTypes
{
    public function run($value): bool
    {
        return in_array($value, ['a', 'b', 'c'], true) || $value === false;
    }
}

?>
