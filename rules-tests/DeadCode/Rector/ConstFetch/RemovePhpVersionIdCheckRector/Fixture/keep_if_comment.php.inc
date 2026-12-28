<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class KeepIfComment
{
    public function run(): string
    {
        // resolve the id
        if (PHP_VERSION_ID >= 80000) {
            // available since PHP 8.0
            $newId = 'new';
        } else {
            $newId = 'old';
        }

        return $newId;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class KeepIfComment
{
    public function run(): string
    {
        // resolve the id
        // available since PHP 8.0
        $newId = 'new';

        return $newId;
    }
}

?>
