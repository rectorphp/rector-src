<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function getterCall($user)
{
    $a = $user->getName() ? $user->getName() : 'default';
    $b = $user?->getName() ? $user?->getName() : 'default';
    $c = $user->getAddress()->getCity() ? $user->getAddress()->getCity() : 'default';
    $d = $user->isActive() ? $user->isActive() : 'default';
    $e = trim($user->getName()) ? trim($user->getName()) : 'default';
}

?>
-----
<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function getterCall($user)
{
    $a = $user->getName() ?: 'default';
    $b = $user?->getName() ?: 'default';
    $c = $user->getAddress()->getCity() ?: 'default';
    $d = $user->isActive() ?: 'default';
    $e = trim($user->getName()) ?: 'default';
}

?>
