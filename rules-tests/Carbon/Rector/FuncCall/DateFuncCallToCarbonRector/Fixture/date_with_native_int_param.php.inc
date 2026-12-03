<?php

namespace Rector\Tests\Carbon\Rector\FuncCall\DateFuncCallToCarbonRector\Fixture;

class DateWithNativeIntParam
{
    public function run(int $timestamp)
    {
        $formatted = date('d.m.Y', $timestamp);
    }
}

?>
-----
<?php

namespace Rector\Tests\Carbon\Rector\FuncCall\DateFuncCallToCarbonRector\Fixture;

class DateWithNativeIntParam
{
    public function run(int $timestamp)
    {
        $formatted = \Carbon\Carbon::createFromTimestamp($timestamp)->format('d.m.Y');
    }
}

?>
