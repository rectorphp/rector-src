<?php

namespace Rector\Tests\Carbon\Rector\FuncCall\DateFuncCallToCarbonRector\Fixture;

class SkipNonIntTimestamp
{
    public function run($timestamp, string $stringTimestamp)
    {
        $formatted = date('d.m.Y', $timestamp);
        $formatted = date('d.m.Y', $stringTimestamp);
    }
}
