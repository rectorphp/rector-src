<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ReassignWithNestedCallOnDimFetch
{
    public function run($item)
    {
        $item = strtolower(trim($item['name']));

        return $item;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class ReassignWithNestedCallOnDimFetch
{
    public function run(array $item)
    {
        $item = strtolower(trim($item['name']));

        return $item;
    }
}

?>
