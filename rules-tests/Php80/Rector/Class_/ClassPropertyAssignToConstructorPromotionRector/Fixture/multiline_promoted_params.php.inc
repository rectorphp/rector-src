<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class MultilinePromotedParams
{
    /**
     * @var \stdClass
     */
    private $viewBuilderFactory;

    /**
     * @var \DateTime
     */
    private $securityChecker;

    public function __construct(\stdClass $viewBuilderFactory, \DateTime $securityChecker)
    {
        $this->viewBuilderFactory = $viewBuilderFactory;
        $this->securityChecker = $securityChecker;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class MultilinePromotedParams
{
    public function __construct(
        private \stdClass $viewBuilderFactory,
        private \DateTime $securityChecker,
    )
    {
    }
}

?>
