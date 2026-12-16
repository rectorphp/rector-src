<?php

namespace Rector\Tests\Issues\AutoImportAliasedNamespace\Fixture;

use Doctrine\ORM\Mapping;
use PhpParser\Node;

#[Mapping\Entity]
final class SkipPlainNamespaceUse
{
    /**
     * @Mapping\Column(type="string")
     */
    #[Mapping\Column]
    private $name;

    /**
     * @param Node\Expr\Variable $variable
     * @return Node\Expr\Assign[]
     */
    public function run($variable, Node\Expr $expr): array
    {
        return [new Node\Expr\Assign($variable, $expr)];
    }
}
