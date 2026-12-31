<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeAnalyzer;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt;
use PhpParser\NodeFinder;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParameterReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\Reflection\ReflectionResolver;
use Rector\StaticTypeMapper\Resolver\ClassNameFromObjectTypeResolver;

final readonly class ByRefArgAnalyzer
{
    public function __construct(
        private NodeFinder $nodeFinder,
        private NodeNameResolver $nodeNameResolver,
        private NodeTypeResolver $nodeTypeResolver,
        private ReflectionResolver $reflectionResolver
    ) {
    }

    /**
     * The callee can keep the reference and read the variable later, e.g. $statement->bindParam(':id', $id)
     *
     * @param Stmt[] $stmts
     */
    public function isPassedByReference(array $stmts, string $variableName): bool
    {
        return $this->nodeFinder->findFirst(
            $stmts,
            fn (Node $node): bool => $node instanceof CallLike && $this->isByRefArgOfCall($node, $variableName)
        ) instanceof Node;
    }

    private function isByRefArgOfCall(CallLike $callLike, string $variableName): bool
    {
        if ($callLike->isPartialFunctionApplication()) {
            return false;
        }

        foreach ($callLike->getArgs() as $position => $arg) {
            if (! $arg->value instanceof Variable || ! $this->nodeNameResolver->isName($arg->value, $variableName)) {
                continue;
            }

            if ($this->isMysqliBoundParam($callLike, $position)) {
                return true;
            }

            $functionLikeReflection = $this->resolveFunctionLikeReflection($callLike);
            if ($functionLikeReflection === null) {
                return false;
            }

            $parameterReflections = ParametersAcceptorSelector::combineAcceptors($functionLikeReflection->getVariants())
                ->getParameters();

            $parameterReflection = $this->matchParameterReflection($arg, $position, $parameterReflections);
            if ($parameterReflection instanceof ParameterReflection && $parameterReflection->passedByReference()->yes()) {
                return true;
            }
        }

        return false;
    }

    private function resolveFunctionLikeReflection(CallLike $callLike): MethodReflection|FunctionReflection|null
    {
        if (! $callLike instanceof MethodCall && ! $callLike instanceof NullsafeMethodCall) {
            return $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($callLike);
        }

        $className = ClassNameFromObjectTypeResolver::resolve($this->resolveCallerType($callLike));
        $methodName = $this->nodeNameResolver->getName($callLike->name);
        if ($className === null || $methodName === null) {
            return null;
        }

        return $this->reflectionResolver->resolveMethodReflection(
            $className,
            $methodName,
            $callLike->getAttribute(AttributeKey::SCOPE)
        );
    }

    /**
     * Without null and false, e.g. ?PDOStatement, or mysqli_stmt|false returned by mysqli::prepare()
     */
    private function resolveCallerType(MethodCall|NullsafeMethodCall $methodCall): Type
    {
        return TypeCombinator::removeFalsey($this->nodeTypeResolver->getType($methodCall->var));
    }

    /**
     * PHPStan does not declare these parameters by reference
     */
    private function isMysqliBoundParam(CallLike $callLike, int $position): bool
    {
        if ($callLike instanceof MethodCall || $callLike instanceof NullsafeMethodCall) {
            return $position >= 1
                && $this->nodeNameResolver->isName($callLike->name, 'bind_param')
                && new ObjectType('mysqli_stmt')
                    ->isSuperTypeOf($this->resolveCallerType($callLike))
                    ->yes();
        }

        return $callLike instanceof FuncCall
            && $position >= 2
            && $this->nodeNameResolver->isName($callLike, 'mysqli_stmt_bind_param');
    }

    /**
     * @param ParameterReflection[] $parameterReflections
     */
    private function matchParameterReflection(
        Arg $arg,
        int $position,
        array $parameterReflections
    ): ?ParameterReflection {
        // named arg can be in any order
        if ($arg->name instanceof Identifier) {
            $argName = $arg->name->toString();

            return array_find(
                $parameterReflections,
                fn (ParameterReflection $parameterReflection): bool => $parameterReflection->getName() === $argName
            );
        }

        if (isset($parameterReflections[$position])) {
            return $parameterReflections[$position];
        }

        // extra args go to the variadic param, e.g. mysqli_stmt::bind_param()
        $lastParameterReflection = end($parameterReflections);
        if ($lastParameterReflection instanceof ParameterReflection && $lastParameterReflection->isVariadic()) {
            return $lastParameterReflection;
        }

        return null;
    }
}
