<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\VersionCompareFuncCallToConstantRector\Fixture;

class MajorVersionCompare
{
    public function run()
    {
        version_compare(PHP_VERSION, '8', '<');
        version_compare('7', PHP_VERSION, 'le');
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\VersionCompareFuncCallToConstantRector\Fixture;

class MajorVersionCompare
{
    public function run()
    {
        PHP_VERSION_ID < 80000;
        70000 <= PHP_VERSION_ID;
    }
}

?>
