<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class GreaterOrEqualRightWithElse
{
    public function run(): string
    {
        if (70400 >= PHP_VERSION_ID) {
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

class GreaterOrEqualRightWithElse
{
    public function run(): string
    {
        // available since PHP 8.0
        $newId = 'new';

        return $newId;
    }
}

?>
