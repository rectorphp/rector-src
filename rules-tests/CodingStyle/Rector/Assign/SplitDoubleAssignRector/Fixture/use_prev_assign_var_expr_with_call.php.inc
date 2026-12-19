<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarExprWithCall
{
    public function run(string $tmpDir, bool $mappingToObject, object $target, \ReflectionClass $targetRefl, int $i)
    {
        $src = $imgFile = $tmpDir . uniqid() . '.png';
        $declaredTarget = $mappedTarget = $mappingToObject ? $target : $targetRefl->newInstanceWithoutConstructor();
        $first = $second = $i++;
        $cloned = $sameCloned = clone $target;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Assign\SplitDoubleAssignRector\Fixture;

final class UsePrevAssignVarExprWithCall
{
    public function run(string $tmpDir, bool $mappingToObject, object $target, \ReflectionClass $targetRefl, int $i)
    {
        $src = $tmpDir . uniqid() . '.png';
        $imgFile = $src;
        $declaredTarget = $mappingToObject ? $target : $targetRefl->newInstanceWithoutConstructor();
        $mappedTarget = $declaredTarget;
        $first = $i++;
        $second = $first;
        $cloned = clone $target;
        $sameCloned = $cloned;
    }
}

?>
