<?php

namespace Rector\Tests\Issues\NamespacedUseAutoImport\Fixture;

use Class_ as ClassOrig;
use PhpParser\Node;

final class ConflictLastNameAliasedUsed
{
    /**
     * @param Node\Stmt\Class_ $param
     */
    public function run($param): void
    {
        new ClassOrig();
    }
}

?>
