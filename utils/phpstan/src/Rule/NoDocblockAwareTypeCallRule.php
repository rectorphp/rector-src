<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Rule;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\Rector\AbstractRector;

/**
 * Types from getType() and similar include PHPDoc types, that can be wrong
 *
 * @implements Rule<MethodCall>
 * @see \Rector\Utils\PHPStan\Tests\Rule\NoDocblockAwareTypeCallRule\NoDocblockAwareTypeCallRuleTest
 */
final class NoDocblockAwareTypeCallRule implements Rule
{
    private const string ERROR_MESSAGE = 'Method %s() includes PHPDoc types, that can be wrong. Use getNativeType() instead.';

    /**
     * @var string[]
     */
    private const array METHOD_NAMES = ['getType', 'isObjectType', 'isObjectTypes', 'isNullableType'];

    /**
     * Expressions, where PHPDoc cannot change the type
     *
     * @var array<class-string<Node>>
     */
    private const array SAFE_EXPR_CLASSES = [New_::class, Scalar::class, ClassConstFetch::class, ConstFetch::class];

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @param MethodCall $node
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier) {
            return [];
        }

        if ($this->isSkippedNamespace($scope)) {
            return [];
        }

        $methodName = $node->name->toString();
        if (! in_array($methodName, self::METHOD_NAMES, true)) {
            return [];
        }

        if (! $this->isDocblockAwareCaller($scope->getType($node->var), $methodName)) {
            return [];
        }

        $firstArg = $node->getArgs()[0] ?? null;
        if ($firstArg === null) {
            return [];
        }

        if ($this->isSafeArgType($scope->getType($firstArg->value))) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(self::ERROR_MESSAGE, $methodName))
                ->identifier('rector.docblockAwareTypeCall')
                ->build(),
        ];
    }

    private function isSkippedNamespace(Scope $scope): bool
    {
        $namespace = (string) $scope->getNamespace();

        return str_starts_with($namespace, 'Rector\\Utils') || str_starts_with($namespace, 'Rector\\Tests');
    }

    private function isDocblockAwareCaller(Type $callerType, string $methodName): bool
    {
        if (new ObjectType(AbstractRector::class)->isSuperTypeOf($callerType)->yes()) {
            return true;
        }

        if (new ObjectType(NodeTypeResolver::class)->isSuperTypeOf($callerType)->yes()) {
            return true;
        }

        return $methodName === 'getType' && new ObjectType(Scope::class)->isSuperTypeOf($callerType)->yes();
    }

    private function isSafeArgType(Type $argType): bool
    {
        if (new ObjectType(Expr::class)->isSuperTypeOf($argType)->no()) {
            return true;
        }

        foreach (self::SAFE_EXPR_CLASSES as $safeExprClass) {
            if (new ObjectType($safeExprClass)->isSuperTypeOf($argType)->yes()) {
                return true;
            }
        }

        return false;
    }
}
