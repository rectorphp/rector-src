<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\OLDCLASSWITHTYPO;

class FullyQualifiedNameInsensitive
{
    /**
     * @param \Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\oldclasswithtypo $value
     */
    public function run($value): OldClassWithTypo
    {
        return new \Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\OldClassWithTYPO();
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\NewClassWithoutTypo;

class FullyQualifiedNameInsensitive
{
    /**
     * @param NewClassWithoutTypo $value
     */
    public function run($value): NewClassWithoutTypo
    {
        return new NewClassWithoutTypo();
    }
}

?>
