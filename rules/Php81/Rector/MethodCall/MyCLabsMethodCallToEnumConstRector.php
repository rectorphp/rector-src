<?php

declare(strict_types=1);

namespace Rector\Php81\Rector\MethodCall;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\ValueObject\PhpVersion;
use Rector\VersionBonding\Contract\MinPhpVersionInterface;

/**
 * @see \Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\MyCLabsMethodCallToEnumConstRectorTest
 */
final class MyCLabsMethodCallToEnumConstRector extends AbstractRector implements MinPhpVersionInterface
{
    /**
     * @var string[]
     */
    private const array ENUM_METHODS = ['from', 'values', 'keys', 'isValid', 'search', 'toArray', 'assertValidValue'];

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Refactor MyCLabs enum fetch to Enum const', [
            new CodeSample(
                <<<'CODE_SAMPLE'
$name = SomeEnum::VALUE()->getKey();
CODE_SAMPLE

                ,
                <<<'CODE_SAMPLE'
$name = SomeEnum::VALUE->name;
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class, StaticCall::class];
    }

    /**
     * @param MethodCall|StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->name instanceof Expr) {
            return null;
        }

        $enumCaseName = $this->getName($node->name);
        if ($enumCaseName === null) {
            return null;
        }

        if ($this->shouldOmitEnumCase($enumCaseName)) {
            return null;
        }

        if ($node instanceof MethodCall) {
            return $this->refactorMethodCall($node, $enumCaseName);
        }

        if (! $this->nodeTypeResolver->isNativeObjectType($node->class, new ObjectType('MyCLabs\Enum\Enum'))) {
            return null;
        }

        $className = $this->getName($node->class);
        if (! is_string($className)) {
            return null;
        }

        if (! $this->isEnumConstant($className, $enumCaseName)) {
            return null;
        }

        // vendor enum stays MyCLabs object, its const is a plain scalar
        if ($this->isVendorClass($className)) {
            return null;
        }

        return $this->nodeFactory->createClassConstFetch($className, $enumCaseName);
    }

    public function provideMinPhpVersion(): int
    {
        return PhpVersion::PHP_81;
    }

    private function isEnumConstant(string $className, string $constant): bool
    {
        if (! $this->reflectionProvider->hasClass($className)) {
            return false;
        }

        $classReflection = $this->reflectionProvider->getClass($className);

        return $classReflection->hasConstant($constant);
    }

    private function isVendorClass(string $className): bool
    {
        $fileName = $this->reflectionProvider->getClass($className)
            ->getFileName();
        if ($fileName === null) {
            return false;
        }

        return str_contains(str_replace('\\', '/', $fileName), '/vendor/');
    }

    private function isVendorEnumType(Type $type): bool
    {
        return array_any($type->getObjectClassNames(), fn (string $className): bool => $this->reflectionProvider->hasClass($className) && $this->isVendorClass($className));
    }

    private function resolveCallerType(Expr $expr): Type
    {
        // magic static call returns the enum itself, its native return type is unknown
        if ($expr instanceof StaticCall && $expr->class instanceof Name) {
            return $this->getType($expr->class);
        }

        return $this->getNativeType($expr);
    }

    private function refactorGetKeyMethodCall(MethodCall $methodCall): ?PropertyFetch
    {
        if (! $methodCall->var instanceof StaticCall) {
            return $this->nodeFactory->createPropertyFetch($methodCall->var, 'name');
        }

        $staticCall = $methodCall->var;
        $className = $this->getName($staticCall->class);
        if ($className === null) {
            return null;
        }

        $enumCaseName = $this->getName($staticCall->name);
        if ($enumCaseName === null) {
            return null;
        }

        if ($this->shouldOmitEnumCase($enumCaseName)) {
            return null;
        }

        $classConstFetch = $this->nodeFactory->createClassConstFetch($className, $enumCaseName);

        return new PropertyFetch($classConstFetch, 'name');
    }

    private function refactorGetValueMethodCall(MethodCall $methodCall): ?PropertyFetch
    {
        if (! $methodCall->var instanceof StaticCall) {
            return $this->nodeFactory->createPropertyFetch($methodCall->var, 'value');
        }

        $staticCall = $methodCall->var;
        $className = $this->getName($staticCall->class);
        if ($className === null) {
            return null;
        }

        $enumCaseName = $this->getName($staticCall->name);
        if ($enumCaseName === null) {
            return null;
        }

        if ($this->shouldOmitEnumCase($enumCaseName)) {
            return null;
        }

        $classConstFetch = $this->nodeFactory->createClassConstFetch($className, $enumCaseName);

        return new PropertyFetch($classConstFetch, 'value');
    }

    private function refactorEqualsMethodCall(MethodCall $methodCall): ?Identical
    {
        $expr = $this->getNonEnumReturnTypeExpr($methodCall->var);
        if (! $expr instanceof Expr) {
            $expr = $this->getValidEnumExpr($methodCall->var);
            if (! $expr instanceof Expr) {
                return null;
            }
        }

        $arg = $methodCall->getArg('variable', 0);
        if (! $arg instanceof Arg) {
            return null;
        }

        $right = $this->getNonEnumReturnTypeExpr($arg->value);
        if (! $right instanceof Expr) {
            $right = $this->getValidEnumExpr($arg->value);
            if (! $right instanceof Expr) {
                return null;
            }
        }

        return new Identical($expr, $right);
    }

    private function isCallerClassEnum(StaticCall|MethodCall $node): bool
    {
        if ($node instanceof StaticCall) {
            return $this->nodeTypeResolver->isNativeObjectType($node->class, new ObjectType('MyCLabs\Enum\Enum'));
        }

        return $this->nodeTypeResolver->isNativeObjectType($node->var, new ObjectType('MyCLabs\Enum\Enum'));
    }

    private function getNonEnumReturnTypeExpr(Node $node): ?Expr
    {
        if (! $node instanceof StaticCall && ! $node instanceof MethodCall) {
            return null;
        }

        if ($this->isCallerClassEnum($node)) {
            $methodName = $this->getName($node->name);
            if ($methodName === null) {
                return null;
            }

            if ($node instanceof StaticCall) {
                $className = $this->getName($node->class);
            }

            if ($node instanceof MethodCall) {
                $className = $this->getName($node->var);
            }

            if ($className === null) {
                return null;
            }

            $classReflection = $this->reflectionProvider->getClass($className);
            // method self::getValidEnumExpr process enum static methods from constants
            if ($classReflection->hasConstant($methodName)) {
                return null;
            }
        }

        return $node;
    }

    private function getValidEnumExpr(Node $node): null|ClassConstFetch|Expr
    {
        return match ($node::class) {
            Variable::class, PropertyFetch::class => $this->getPropertyFetchOrVariable($node),
            StaticCall::class => $this->getEnumConstFetch($node),
            default => null,
        };
    }

    /**
     * @template TExpr of PropertyFetch|Variable
     * @param TExpr $expr
     * @return TExpr|null
     */
    private function getPropertyFetchOrVariable(PropertyFetch|Variable $expr): null|PropertyFetch|Variable
    {
        if (! $this->nodeTypeResolver->isNativeObjectType($expr, new ObjectType('MyCLabs\Enum\Enum'))) {
            return null;
        }

        return $expr;
    }

    private function getEnumConstFetch(StaticCall $staticCall): null|ClassConstFetch
    {
        $className = $this->getName($staticCall->class);
        if ($className === null) {
            return null;
        }

        $enumCaseName = $this->getName($staticCall->name);
        if ($enumCaseName === null) {
            return null;
        }

        if ($this->shouldOmitEnumCase($enumCaseName)) {
            return null;
        }

        return $this->nodeFactory->createClassConstFetch($className, $enumCaseName);
    }

    private function refactorMethodCall(MethodCall $methodCall, string $methodName): null|PropertyFetch|Identical
    {
        if (! in_array($methodName, ['getKey', 'getValue', 'equals'], true)) {
            return null;
        }

        $callerType = $this->resolveCallerType($methodCall->var);
        if (! (new ObjectType('MyCLabs\Enum\Enum'))->isSuperTypeOf($callerType)->yes()) {
            return null;
        }

        if ($this->isVendorEnumType($callerType)) {
            return null;
        }

        if ($methodName === 'getKey') {
            return $this->refactorGetKeyMethodCall($methodCall);
        }

        if ($methodName === 'getValue') {
            return $this->refactorGetValueMethodCall($methodCall);
        }

        return $this->refactorEqualsMethodCall($methodCall);
    }

    private function shouldOmitEnumCase(string $enumCaseName): bool
    {
        return in_array($enumCaseName, self::ENUM_METHODS, true);
    }
}
