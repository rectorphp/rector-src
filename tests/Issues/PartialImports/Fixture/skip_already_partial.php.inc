<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node;

final class SkipAlreadyPartial
{
    /**
     * @return iterable<Node\Expr\Assign>
     */
    public function run(Node\Expr $expr): iterable
    {
        yield new Node\Expr\Assign($expr, $expr);
    }
}
