<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node as PhpParserNode;
use PhpParser\Node\Expr\Assign;

final class AliasedRoot
{
    public function run(PhpParserNode $node): bool
    {
        return $node instanceof Assign;
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node as PhpParserNode;

final class AliasedRoot
{
    public function run(PhpParserNode $node): bool
    {
        return $node instanceof PhpParserNode\Expr\Assign;
    }
}

?>
