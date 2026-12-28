<?php

namespace Rector\Tests\Php80\Rector\NotIdentical\MbStrContainsRector\Fixture;

class SkipUnpackedArgs
{
    public function run(string $haystack, string $needle, array $rest, array $args)
    {
        $result = mb_strpos($haystack, $needle, 0, ...$rest) !== false;
        $result = mb_strpos($haystack, ...$rest) !== false;

        return mb_strpos(...$args) !== false;
    }
}
