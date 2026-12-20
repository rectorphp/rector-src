<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

interface FirstUnrelatedInterface
{
}

interface SecondUnrelatedInterface
{
}

abstract class CallOnUnrelatedIntersection
{
    public function run(FirstUnrelatedInterface&SecondUnrelatedInterface $another)
    {
        $another->getDefaultIndent();

        return [$another, 'getDefaultIndent'];
    }

    private function getDefaultIndent()
    {
        return '    ';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

interface FirstUnrelatedInterface
{
}

interface SecondUnrelatedInterface
{
}

abstract class CallOnUnrelatedIntersection
{
    public function run(FirstUnrelatedInterface&SecondUnrelatedInterface $another)
    {
        $another->getDefaultIndent();

        return [$another, 'getDefaultIndent'];
    }
}

?>
