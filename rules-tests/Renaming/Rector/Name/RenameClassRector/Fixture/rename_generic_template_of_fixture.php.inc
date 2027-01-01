<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use MyNamespace\MylegacyClass;

/**
 * @template T of MylegacyClass
 */
interface MyServiceInterface
{
    /**
     * @return T
     */
    public function get(): MylegacyClass;
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use MyNewNamespace\MyNewClass;

/**
 * @template T of MyNewClass
 */
interface MyServiceInterface
{
    /**
     * @return T
     */
    public function get(): MyNewClass;
}

?>
