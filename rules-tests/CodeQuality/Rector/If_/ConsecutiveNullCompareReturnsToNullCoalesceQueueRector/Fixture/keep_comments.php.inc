<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ConsecutiveNullCompareReturnsToNullCoalesceQueueRector\Fixture;

final class KeepComments
{
    private ?string $name = null;

    private ?string $title = null;

    public function run()
    {
        // the name is the best one
        if ($this->name !== null) {
            return $this->name;
        }

        // the title is fine as well
        if ($this->title !== null) {
            return $this->title;
        }

        // nothing found
        return null;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ConsecutiveNullCompareReturnsToNullCoalesceQueueRector\Fixture;

final class KeepComments
{
    private ?string $name = null;

    private ?string $title = null;

    public function run()
    {
        // the name is the best one
        // the title is fine as well
        // nothing found
        return $this->name ?? $this->title;
    }
}

?>
