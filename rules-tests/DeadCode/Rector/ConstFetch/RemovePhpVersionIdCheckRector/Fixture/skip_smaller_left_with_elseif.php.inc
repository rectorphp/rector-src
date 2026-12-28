<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class SkipSmallerLeftWithElseif
{
    public function run(): string
    {
        if (PHP_VERSION_ID < 80000) {
            $newId = 'old';
        } elseif (PHP_OS_FAMILY === 'Windows') {
            $newId = 'windows';
        } else {
            $newId = 'new';
        }

        return $newId;
    }
}

?>
