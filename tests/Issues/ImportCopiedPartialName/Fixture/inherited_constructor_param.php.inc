<?php

namespace Rector\Tests\Issues\ImportCopiedPartialName\Fixture;

use Rector\Tests\Issues\ImportCopiedPartialName\Source\ParentWithPartialName;

final class InheritedConstructorParam extends ParentWithPartialName
{
}

?>
-----
<?php

namespace Rector\Tests\Issues\ImportCopiedPartialName\Fixture;

use Rector\Tests\Issues\ImportCopiedPartialName\Source\Sub\SomeDependency;
use PhpParser\NodeFinder;
use Rector\Tests\Issues\ImportCopiedPartialName\Source\ParentWithPartialName;

final class InheritedConstructorParam extends ParentWithPartialName
{
    public function __construct(SomeDependency $someDependency, private readonly NodeFinder $nodeFinder)
    {
        parent::__construct($someDependency);
    }
}

?>
