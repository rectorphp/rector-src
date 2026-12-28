<?php

namespace Rector\Tests\Php53\Rector\Ternary\TernaryToElvisRector\Fixture;

function skipNonGetterCall($repository, $id)
{
    $a = $repository->find($id) ? $repository->find($id) : 'default';
    $b = $repository->next() ? $repository->next() : 'default';
    $c = $repository->getItem($id) ? $repository->getItem($id) : 'default';
    $d = $repository->createUser()->getName() ? $repository->createUser()->getName() : 'default';
    $e = $repository->issue() ? $repository->issue() : 'default';
}
