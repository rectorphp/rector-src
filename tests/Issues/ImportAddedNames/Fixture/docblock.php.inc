<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use Old\Finder;

final class Docblock
{
    /**
     * @param Finder[] $finders
     * @param \App\Another $another
     */
    public function run(First $first, array $finders, $another): ?Finder
    {
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use PhpParser\NodeFinder;

final class Docblock
{
    /**
     * @param NodeFinder[] $finders
     * @param \App\Another $another
     */
    public function run(First $first, array $finders, $another): ?NodeFinder
    {
    }
}
