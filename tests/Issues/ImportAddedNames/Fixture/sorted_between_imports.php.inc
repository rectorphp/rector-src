<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use Old\Logger;
use Zoo\Last;

final class SortedBetweenImports
{
    public function run(First $first, Last $last): Logger
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use Modern\FileLogger;
use Zoo\Last;

final class SortedBetweenImports
{
    public function run(First $first, Last $last): FileLogger
    {
    }
}
