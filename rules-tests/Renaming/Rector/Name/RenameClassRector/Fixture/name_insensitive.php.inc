<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\OldClassWithTypo;

class NameInsensitive extends OldClassWithTypO
{
    public function run(): OLDClassWithTYPO
    {
        $oldClassWithTypo = new OldClassWithTYPO;

        return $oldClassWithTypo;
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Rector\Tests\Renaming\Rector\Name\RenameClassRector\Source\NewClassWithoutTypo;

class NameInsensitive extends NewClassWithoutTypo
{
    public function run(): NewClassWithoutTypo
    {
        $oldClassWithTypo = new NewClassWithoutTypo;

        return $oldClassWithTypo;
    }
}

?>
