<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\{First, Second};

final class WithGroupUse
{
    public function run(First $first, Second $second, \Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Modern\FileLogger;
use App\{First, Second};

final class WithGroupUse
{
    public function run(First $first, Second $second, FileLogger $logger)
    {
    }
}
