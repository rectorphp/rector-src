<?php

namespace Rector\Tests\Php80\Rector\NotIdentical\MbStrContainsRector\Fixture;

class SkipEncoding
{
    public function run($text, $encoding)
    {
        $isMatch = mb_strpos($text, 'a', 0, $encoding) !== false;
        $isMatch = mb_strstr($text, 'a', false, $encoding) !== false;
        $isMatch = mb_strstr($text, 'a', encoding: $encoding) !== false;
    }
}
