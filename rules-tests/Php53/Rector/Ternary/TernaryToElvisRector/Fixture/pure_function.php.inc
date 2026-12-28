<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function pureFunction($value, array $items)
{
    $a = trim($value) ? trim($value) : 'default';
    $b = count($items) ? count($items) : 'default';
}

?>
-----
<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function pureFunction($value, array $items)
{
    $a = trim($value) ?: 'default';
    $b = count($items) ?: 'default';
}

?>
