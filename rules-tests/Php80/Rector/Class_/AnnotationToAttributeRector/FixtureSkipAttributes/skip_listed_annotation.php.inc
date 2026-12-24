<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\FixtureSkipAttributes;

final class SkipListedAnnotation
{
    /**
     * @OldName1(limit=10, period=100)
     * @OldName2(action=login)
     */
    public function someStep(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\FixtureSkipAttributes;

final class SkipListedAnnotation
{
    /**
     * @OldName1(limit=10, period=100)
     */
    #[\Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\NewName2(action: 'login')]
    public function someStep(): void
    {
    }
}

?>
