<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Old\Logger;

final class DocblockNotInstalledClass
{
    /**
     * @var Logger[]
     */
    private array $loggers = [];
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Modern\FileLogger;

final class DocblockNotInstalledClass
{
    /**
     * @var FileLogger[]
     */
    private array $loggers = [];
}
