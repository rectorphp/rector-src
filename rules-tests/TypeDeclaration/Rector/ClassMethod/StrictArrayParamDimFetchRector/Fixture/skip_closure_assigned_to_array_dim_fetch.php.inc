<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipClosureAssignedToArrayDimFetch
{
    public function run(\ArrayAccess $container): void
    {
        $container['cache'] = function ($container) {
            return $container['cache_factory'];
        };
    }
}
