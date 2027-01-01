<?php

namespace Rector\Tests\Issues\ClassAttributeStringClassName\Fixture;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\DiscriminatorMap({"page" = "Rector\Tests\Issues\ClassAttributeStringClassName\Source\Page"})
 */
class Statistic
{
}

?>
-----
<?php

namespace Rector\Tests\Issues\ClassAttributeStringClassName\Fixture;

use Doctrine\ORM\Mapping as ORM;
use Rector\Tests\Issues\ClassAttributeStringClassName\Source\Page;

#[ORM\DiscriminatorMap(['page' => Page::class])]
class Statistic
{
}

?>
