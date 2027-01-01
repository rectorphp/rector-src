<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class AppendAfterNegativeKey
{
    public function run(): array
    {
        $items[-5] = 'minus five';
        $items[0] = 'zero';
        $items[] = 'one';

        return $items;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class AppendAfterNegativeKey
{
    public function run(): array
    {
        return [
            -5 => 'minus five',
            0 => 'zero',
            'one',
        ];
    }
}

?>
