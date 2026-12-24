<?php

namespace Rector\Tests\Issues\SkipImportPaths\Fixture;

final class ImportNames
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
-----
<?php

namespace Rector\Tests\Issues\SkipImportPaths\Fixture;

use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr;

final class ImportNames
{
    /**
     * @param Assign $assign
     */
    public function run(Assign $assign): Expr
    {
        return $assign->expr;
    }
}

?>
