<?php

namespace Rector\Tests\DeadCode\Rector\ConstFetch\RemovePhpVersionIdCheckRector\Fixture;

class GreaterOrEqualLeftWithElse
{
    public function run(): string
    {
        if (PHP_VERSION_ID >= 80000) {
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

class GreaterOrEqualLeftWithElse
{
    public function run(): string
    {
        $newId = 'new';

        return $newId;
    }
}

?>
