<?php

namespace Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Fixture;

use Rector\Tests\Renaming\Rector\Class_\RenameAttributeRector\Source\SimpleRoute;

final class MultiplePlaces
{
    #[SimpleRoute()]
    #[SimpleRoute('another')]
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

final class MultiplePlaces
{
    #[NextRoute()]
    #[NextRoute('another')]
    public function subscribe()
    {
    }
}

?>
