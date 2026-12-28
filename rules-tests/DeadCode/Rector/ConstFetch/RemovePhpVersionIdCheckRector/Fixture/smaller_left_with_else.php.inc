<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class SmallerLeftWithElse
{
    public function run(): string
    {
        if (PHP_VERSION_ID < 80000) {
            $newId = 'old';
        } else {
            // available since PHP 8.0
            $newId = 'new';
        }

        return $newId;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class SmallerLeftWithElse
{
    public function run(): string
    {
        // available since PHP 8.0
        $newId = 'new';

        return $newId;
    }
}

?>
