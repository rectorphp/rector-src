<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class KeepCommentAboveProperty
{
    // time in seconds
    private int $timeout;

    # deprecated since 2.0
    /**
     * @var string[]
     */
    private array $names;

    private bool $isEnabled;

    public function __construct(int $timeout, array $names, bool $isEnabled)
    {
        $this->timeout = $timeout;
        $this->names = $names;
        $this->isEnabled = $isEnabled;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class KeepCommentAboveProperty
{
    /**
     * @param string[] $names
     */
    public function __construct(
        // time in seconds
        private int $timeout,
        # deprecated since 2.0
        private array $names,
        private bool $isEnabled,
    ) {
    }
}

?>
