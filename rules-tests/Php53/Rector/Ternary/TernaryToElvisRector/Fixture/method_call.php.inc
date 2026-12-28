<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function methodCall($user, $id)
{
    $a = $user->getName() ? $user->getName() : 'default';
    $b = $user?->getName() ? $user?->getName() : 'default';
    $c = $user->getAddress()->getCity() ? $user->getAddress()->getCity() : 'default';
    $d = $user->find($id) ? $user->find($id) : 'default';
    $e = User::create() ? User::create() : 'default';
}

?>
-----
<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function methodCall($user, $id)
{
    $a = $user->getName() ?: 'default';
    $b = $user?->getName() ?: 'default';
    $c = $user->getAddress()->getCity() ?: 'default';
    $d = $user->find($id) ?: 'default';
    $e = User::create() ?: 'default';
}

?>
