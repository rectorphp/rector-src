<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class RemoveLeadingParamWithOtherClassDocblockCaller
{
    /**
     * @param \DateTime $doc
     */
    public function go($doc)
    {
        $this->mid(1, 2);
        $doc->mid(1, 2);
    }

    private function mid($unused, $value)
    {
        echo $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class RemoveLeadingParamWithOtherClassDocblockCaller
{
    /**
     * @param \DateTime $doc
     */
    public function go($doc)
    {
        $this->mid(2);
        $doc->mid(1, 2);
    }

    private function mid($value)
    {
        echo $value;
    }
}

?>
