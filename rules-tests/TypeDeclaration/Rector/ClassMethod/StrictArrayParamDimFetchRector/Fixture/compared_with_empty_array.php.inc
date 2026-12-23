<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ComparedWithEmptyArray
{
    public function run($data)
    {
        return $data === [] ? 'nothing' : $data['name'];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ComparedWithEmptyArray
{
    public function run(array $data)
    {
        return $data === [] ? 'nothing' : $data['name'];
    }
}

?>
