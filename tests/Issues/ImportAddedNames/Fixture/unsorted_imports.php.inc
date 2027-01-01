<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Zoo\Last;
use App\First;

final class UnsortedImports
{
    public function run(First $first, Last $last, \Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Zoo\Last;
use App\First;
use Modern\FileLogger;

final class UnsortedImports
{
    public function run(First $first, Last $last, FileLogger $logger)
    {
    }
}
