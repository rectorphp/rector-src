<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\VersionCompareFuncCallToConstantRector\Fixture;

class SkipShortVersionEquality
{
    public function run()
    {
        version_compare(PHP_VERSION, '5.3', '>');
        version_compare(PHP_VERSION, '5.3', '<=');
        version_compare(PHP_VERSION, '5.3', '=');
        version_compare(PHP_VERSION, '8.0.0-dev', '!=');

        version_compare('5.3', PHP_VERSION, 'lt');
        version_compare('5.3', PHP_VERSION, 'ge');
        version_compare('5.3', PHP_VERSION, 'eq');

        version_compare(PHP_VERSION, '7.4.33.1', '>=');
    }
}

?>
