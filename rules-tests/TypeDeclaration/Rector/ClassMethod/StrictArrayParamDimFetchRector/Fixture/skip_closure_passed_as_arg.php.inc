<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipClosurePassedAsArg
{
    public function register($container): void
    {
        $container->bind('password', function ($app) {
            return $app['config']['auth.password_timeout'];
        });
    }
}
