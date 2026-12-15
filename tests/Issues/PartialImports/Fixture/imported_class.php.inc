<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Variable;
use PhpParser\NodeTraverser;

final class ImportedClass
{
    /**
     * @param Variable[] $variables
     * @return iterable<Assign>
     */
    public function run(array $variables, NodeTraverser $nodeTraverser): iterable
    {
        yield new Assign($variables[0], $variables[1]);
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node;
use PhpParser\NodeTraverser;

final class ImportedClass
{
    /**
     * @param Node\Expr\Variable[] $variables
     * @return iterable<Node\Expr\Assign>
     */
    public function run(array $variables, NodeTraverser $nodeTraverser): iterable
    {
        yield new Node\Expr\Assign($variables[0], $variables[1]);
    }
}

?>
