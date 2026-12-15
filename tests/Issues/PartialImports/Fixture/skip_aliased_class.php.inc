<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node\Expr\Assign as AssignExpr;

final class SkipAliasedClass
{
    /**
     * @return AssignExpr[]
     */
    public function run(AssignExpr $assignExpr): array
    {
        return [$assignExpr];
    }
}
