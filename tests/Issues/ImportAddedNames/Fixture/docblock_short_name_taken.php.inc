<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;

final class DocblockShortNameTaken
{
    /**
     * @return FileLogger|\Old\Logger
     */
    public function run(First $first)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;

final class DocblockShortNameTaken
{
    /**
     * @return FileLogger|\Modern\FileLogger
     */
    public function run(First $first)
    {
    }
}
