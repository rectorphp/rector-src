<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\ClassMethodArrayDocblockParamFromLocalCallsRector\Fixture;

final class ThreeItemTypes
{
    public function go()
    {
        $this->run(['item1']);
        $this->run([123]);
        $this->run([true]);
    }

    private function run(array $items)
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\ClassMethodArrayDocblockParamFromLocalCallsRector\Fixture;

final class ThreeItemTypes
{
    public function go()
    {
        $this->run(['item1']);
        $this->run([123]);
        $this->run([true]);
    }

    /**
     * @param bool[]|int[]|string[] $items
     */
    private function run(array $items)
    {
    }
}

?>
