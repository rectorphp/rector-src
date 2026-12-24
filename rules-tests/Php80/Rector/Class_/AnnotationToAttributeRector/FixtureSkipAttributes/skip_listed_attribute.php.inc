<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\FixtureSkipAttributes;

use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\ManyToMany;

/**
 * @Entity
 */
class SkipListedAttribute
{
    /**
     * @ManyToMany(targetEntity="Phonenumber")
     */
    public $phonenumbers;
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\FixtureSkipAttributes;

use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\ManyToMany;

#[Entity]
class SkipListedAttribute
{
    /**
     * @ManyToMany(targetEntity="Phonenumber")
     */
    public $phonenumbers;
}

?>
