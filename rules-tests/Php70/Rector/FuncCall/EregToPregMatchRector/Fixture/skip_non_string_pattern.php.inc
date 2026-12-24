<?php

namespace Rector\Tests\Php70\Rector\FuncCall\EregToPregMatchRector\Fixture;

class SkipNonStringPattern
{
    public function run($value, $suffix)
    {
        $pattern = '^[a-z]+$';

        ereg($pattern, $value);
        ereg('^[a-z]+' . $suffix, $value);
        $result = ereg($pattern, $value, $matches);
    }
}
