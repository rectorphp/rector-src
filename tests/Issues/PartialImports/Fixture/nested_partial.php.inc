<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node\Expr;

final class NestedPartial
{
    public function run(Expr $expr): bool
    {
        return $expr instanceof Expr\Assign;
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node;

final class NestedPartial
{
    public function run(Node\Expr $expr): bool
    {
        return $expr instanceof Node\Expr\Assign;
    }
}

?>
