<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class TrailingCommentOfPreviousProperty
{
    private int $timeout; // time in seconds
    private int $retries; // max attempts
    // name of the client
    private string $name;

    public function __construct(int $timeout, int $retries, string $name)
    {
        $this->timeout = $timeout;
        $this->retries = $retries;
        $this->name = $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class TrailingCommentOfPreviousProperty
{
    public function __construct(
        private int $timeout,
        private int $retries,
        // name of the client
        private string $name,
    ) {
    }
}

?>
