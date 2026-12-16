<?php

namespace Rector\Tests\Issues\AutoImportAliasedNamespace\Fixture;

use PhpParser\Node as PhpNode;

final class SkipNestedAliasedDocblock
{
    /**
     * @var PhpNode\Expr\Assign|null
     */
    private $assign;

    /**
     * @param PhpNode\Expr\Variable $variable
     * @return PhpNode\Expr\Assign[]
     */
    public function run($variable): array
    {
        return [new PhpNode\Expr\Assign($variable, $variable)];
    }
}
