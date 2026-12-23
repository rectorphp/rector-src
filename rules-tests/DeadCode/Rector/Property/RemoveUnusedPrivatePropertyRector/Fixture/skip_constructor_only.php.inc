<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

class SkipConstructorOnly
{
    /**
     * @var int
     */
    private $contentFinder;

    public function __construct(int $contentFinder)
    {
        $this->contentFinder = $contentFinder;
    }
}

?>
