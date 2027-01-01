<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Old\Finder;

final class AllImportsReplaced
{
    public function run(Finder $finder, \Old\Logger $logger)
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use Modern\FileLogger;
use PhpParser\NodeFinder;

final class AllImportsReplaced
{
    public function run(NodeFinder $finder, FileLogger $logger)
    {
    }
}
