<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\FixtureAutoImportNames;

use SomeUnusedClass;

/**
 * @param \ArrayObject $someOldClass
 */
function renameDocblockAndReplaceUnusedImport(\ArrayObject $someOldClass)
{
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\FixtureAutoImportNames;

use ArrayAccess;

/**
 * @param ArrayAccess $someOldClass
 */
function renameDocblockAndReplaceUnusedImport(ArrayAccess $someOldClass)
{
}

?>
