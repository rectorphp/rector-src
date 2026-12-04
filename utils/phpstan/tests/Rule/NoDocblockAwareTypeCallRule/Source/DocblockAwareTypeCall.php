<?php

declare(strict_types=1);

namespace Rector\Fixture\NoDocblockAwareTypeCallRule;

use PhpParser\Node\Expr\Variable;
use PHPStan\Analyser\Scope;
use Rector\NodeTypeResolver\NodeTypeResolver;

final class DocblockAwareTypeCall
{
    public function run(NodeTypeResolver $nodeTypeResolver, Scope $scope): void
    {
        $variable = new Variable('value');

        $nodeTypeResolver->getType($variable);
        $nodeTypeResolver->isNullableType($variable);
        $scope->getType($variable);
    }
}
