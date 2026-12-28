<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipByRefParam
{
    public function run()
    {
        $this->fill($result);

        return $result;
    }

    private function fill(&$result)
    {
        $result['name'] = 'value';
    }
}
