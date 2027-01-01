<?php

namespace Rector\Tests\Issues\BlankLineAfterReplacedImports\Fixture;

use PhpParser\Node\Expr\Assign;

/**
 * Some comment
 */
final class MoreImports
{
    public function run(\PhpParser\NodeTraverser $nodeTraverser, \PhpParser\NodeFinder $nodeFinder): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\BlankLineAfterReplacedImports\Fixture;

use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;

/**
 * Some comment
 */
final class MoreImports
{
    public function run(NodeTraverser $nodeTraverser, NodeFinder $nodeFinder): void
    {
    }
}

?>
