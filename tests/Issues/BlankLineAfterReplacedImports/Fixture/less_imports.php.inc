<?php

namespace Rector\Tests\Issues\BlankLineAfterReplacedImports\Fixture;

use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Variable;

final class LessImports
{
    public function run(\PhpParser\NodeTraverser $nodeTraverser): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\BlankLineAfterReplacedImports\Fixture;

use PhpParser\NodeTraverser;

final class LessImports
{
    public function run(NodeTraverser $nodeTraverser): void
    {
    }
}

?>
