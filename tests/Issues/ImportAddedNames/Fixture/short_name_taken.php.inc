<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\FileLogger;

final class ShortNameTaken
{
    public function run(FileLogger $fileLogger, \Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\FileLogger;

final class ShortNameTaken
{
    public function run(FileLogger $fileLogger, \Modern\FileLogger $logger)
    {
    }
}
