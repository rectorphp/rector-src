<?php

namespace Rector\Tests\Issues\AutoImportAliasedNamespace\Fixture;

use PhpParser\Node;

final class FullyQualifiedNextToPartial
{
    /**
     * @return \PhpParser\Node\Expr\Variable[]
     */
    public function run(Node\Expr\Assign $assign): array
    {
        return [new \PhpParser\Node\Expr\Variable('value')];
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\AutoImportAliasedNamespace\Fixture;

use PhpParser\Node\Expr\Variable;
use PhpParser\Node;

final class FullyQualifiedNextToPartial
{
    /**
     * @return Variable[]
     */
    public function run(Node\Expr\Assign $assign): array
    {
        return [new Variable('value')];
    }
}

?>
