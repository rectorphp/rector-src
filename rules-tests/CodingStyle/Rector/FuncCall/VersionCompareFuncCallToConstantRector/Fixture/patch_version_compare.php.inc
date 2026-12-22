<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\VersionCompareFuncCallToConstantRector\Fixture;

class PatchVersionCompare
{
    public function run()
    {
        version_compare(PHP_VERSION, '5.3.7', '<');
        version_compare(PHP_VERSION, '7.4.33', '>=');
        version_compare(PHP_VERSION, '8.0.0-dev', '>=');

        version_compare('8.1.10', PHP_VERSION, 'gt');
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\VersionCompareFuncCallToConstantRector\Fixture;

class PatchVersionCompare
{
    public function run()
    {
        PHP_VERSION_ID < 50307;
        PHP_VERSION_ID >= 70433;
        PHP_VERSION_ID >= 80000;

        80110 > PHP_VERSION_ID;
    }
}

?>
