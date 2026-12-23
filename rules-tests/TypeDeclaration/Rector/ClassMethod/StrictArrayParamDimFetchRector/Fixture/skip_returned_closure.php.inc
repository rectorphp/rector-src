<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

class SkipReturnedClosure
{
    public function resolve($item)
    {
        return function ($item) {
            return $item['name'];
        };
    }
}
