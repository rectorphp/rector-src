<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Old\Logger;

final class KeepImportUsedInDocblock
{
    /**
     * @see Logger::log()
     */
    public function run(Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Modern\FileLogger;
use Old\Logger;

final class KeepImportUsedInDocblock
{
    /**
     * @see Logger::log()
     */
    public function run(FileLogger $logger)
    {
    }
}
