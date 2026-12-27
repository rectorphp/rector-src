<?php

namespace Rector\Tests\Php55\Rector\Class_\ClassConstantToSelfClassRector\Fixture;

function outsideClass()
{
    return __CLASS__;
}

echo __CLASS__;

$closure = function () {
    return __CLASS__;
};
