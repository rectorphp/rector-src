<?php

namespace Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Fixture;

use Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Source\SimpleRoute;

final class SomeClass
{
    #[SimpleRoute()]
    public function subscribe()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Fixture;

use Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Source\NextRoute;
use Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Source\SimpleRoute;

final class SomeClass
{
    #[NextRoute()]
    public function subscribe()
    {
    }
}

?>
