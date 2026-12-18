<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class SkipMethodReferenceWithLeadingSlash
{
    public function run($routes, string $method)
    {
        $routes->get('type', '\PHPStan\Type\ObjectType::describe');
        $routes->get('type', '\PHPStan\Type\ObjectType::' . $method);
    }
}
