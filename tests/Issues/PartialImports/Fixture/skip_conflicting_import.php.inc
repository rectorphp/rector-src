<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node\Expr\Assign;
use PHPStan\PhpDocParser\Ast\Node;

final class SkipConflictingImport
{
    /**
     * @return Assign[]
     */
    public function run(Node $node, Assign $assign): array
    {
        return [$assign];
    }
}
