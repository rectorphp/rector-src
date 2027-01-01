<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;

final class KeepWrittenFullyQualifiedName
{
    /**
     * @param \App\Another $another
     */
    public function run(First $first, \App\Another $another, \Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use Modern\FileLogger;

final class KeepWrittenFullyQualifiedName
{
    /**
     * @param \App\Another $another
     */
    public function run(First $first, \App\Another $another, FileLogger $logger)
    {
    }
}
