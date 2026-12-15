<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

final class FullyQualifiedClass
{
    /**
     * @return \PhpParser\Node\Expr\Assign[]
     */
    public function run(\PhpParser\Node $node, \PhpParser\NodeTraverser $nodeTraverser): array
    {
        return [new \PhpParser\Node\Expr\Assign($node, $node)];
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node;
use PhpParser\NodeTraverser;

final class FullyQualifiedClass
{
    /**
     * @return Node\Expr\Assign[]
     */
    public function run(Node $node, NodeTraverser $nodeTraverser): array
    {
        return [new Node\Expr\Assign($node, $node)];
    }
}

?>
