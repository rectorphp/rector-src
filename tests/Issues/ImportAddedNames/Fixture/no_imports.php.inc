<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

final class NoImports
{
    public function run(\Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

final class NoImports
{
    public function run(\Modern\FileLogger $logger)
    {
    }
}
