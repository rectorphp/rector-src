<?php

namespace Rector\Tests\Issues\SkipImportPaths\Fixture;

final class SkipImportNames
{
    /**
     * @param \PhpParser\Node\Expr\Assign $assign
     */
    public function run(\PhpParser\Node\Expr\Assign $assign): \PhpParser\Node\Expr
    {
        return $assign->expr;
    }
}

?>
