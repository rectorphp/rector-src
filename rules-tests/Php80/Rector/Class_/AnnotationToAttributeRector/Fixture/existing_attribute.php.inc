<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture;

use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\SameName;
use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\GenericAnnotation;

final class ExistingAttribute
{
    /**
     * @SameName
     */
    #[SameName]
    public function imported()
    {
    }

    /**
     * Keep this text
     *
     * @SameName
     */
    #[\Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\SameName]
    public function fullyQualified()
    {
    }

    /**
     * @SameName
     * @GenericAnnotation("value")
     */
    #[SameName, GenericAnnotation('value')]
    public function grouped()
    {
    }

    /**
     * @GenericAnnotation("value")
     */
    #[GenericAnnotation('another value')]
    public function differentArguments()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture;

use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\SameName;
use Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\GenericAnnotation;

final class ExistingAttribute
{
    #[SameName]
    public function imported()
    {
    }

    /**
     * Keep this text
     */
    #[\Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Source\Attribute\SameName]
    public function fullyQualified()
    {
    }

    #[SameName, GenericAnnotation('value')]
    public function grouped()
    {
    }

    #[GenericAnnotation('another value')]
    #[GenericAnnotation('value')]
    public function differentArguments()
    {
    }
}

?>
