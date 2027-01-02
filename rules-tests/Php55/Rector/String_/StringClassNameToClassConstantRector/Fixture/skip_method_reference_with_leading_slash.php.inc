<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class SkipMethodReferenceWithLeadingSlash
{
    public function run($routes, string $method)
    {
        $routes->get('login', '\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::run');
        $routes->get('logout', '\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::' . $method);
        $routes->get('self', '\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture\SkipMethodReferenceWithLeadingSlash::run');
    }
}
