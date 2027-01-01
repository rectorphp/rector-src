<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\OldClass;

/**
 * @property OldClass $some
 * @property-read OldClass $someRead
 * @property-write OldClass $someWrite
 */
class RenamePropertyRead
{
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\NewClass;

/**
 * @property NewClass $some
 * @property-read NewClass $someRead
 * @property-write NewClass $someWrite
 */
class RenamePropertyRead
{
}

?>
