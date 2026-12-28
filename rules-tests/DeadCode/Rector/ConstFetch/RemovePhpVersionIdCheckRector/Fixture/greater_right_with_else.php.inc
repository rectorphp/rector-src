<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class GreaterRightWithElse
{
    public function run(): string
    {
        if (80000 > PHP_VERSION_ID) {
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

class GreaterRightWithElse
{
    public function run(): string
    {
        // available since PHP 8.0
        $newId = 'new';

        return $newId;
    }
}

?>
