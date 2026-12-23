<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipIssetParam
{
    public function run($data)
    {
        return isset($data) ? $data['name'] : 'nothing';
    }
}
