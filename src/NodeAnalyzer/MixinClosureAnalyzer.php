<?php

declare(strict_types=1);

namespace Rector\NodeAnalyzer;

use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Reflection\MethodReflection;
use Rector\PhpParser\AstResolver;
use Rector\PhpParser\Node\BetterNodeFinder;

/**
 * A mixin method returns only closures, e.g. for Builder::mixin() of Laravel,
 * which binds them to another object
 * @see \Rector\Tests\NodeAnalyzer\MixinClosureAnalyzerTest
 */
final readonly class MixinClosureAnalyzer
{
    public function __construct(
        private AstResolver $astResolver,
        private BetterNodeFinder $betterNodeFinder,
    ) {
    }

    public function returnsOnlyClosures(MethodReflection $methodReflection): bool
    {
        $classMethod = $this->astResolver->resolveClassMethodFromMethodReflection($methodReflection);
        if (! $classMethod instanceof ClassMethod) {
            return false;
        }

        $returns = $this->betterNodeFinder->findReturnsScoped($classMethod);
        if ($returns === []) {
            return false;
        }

        return array_all(
            $returns,
            fn ($return): bool => $return->expr instanceof Closure || $return->expr instanceof ArrowFunction
        );
    }
}
