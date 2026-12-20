<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DefaultInFinalClass
{
    protected $prefix = '';

    public function __construct($prefix = '')
    {
        $this->prefix = $prefix;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class DefaultInFinalClass
{
    public function __construct(
        protected $prefix = '',
    ) {
    }
}

?>
