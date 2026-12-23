<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class IssetDimFetch
{
    public function run($data)
    {
        return isset($data['name']) ? $data['name'] : 'nothing';
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class IssetDimFetch
{
    public function run(array $data)
    {
        return isset($data['name']) ? $data['name'] : 'nothing';
    }
}

?>
