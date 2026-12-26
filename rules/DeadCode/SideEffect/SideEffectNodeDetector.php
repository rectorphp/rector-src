<?php

declare(strict_types=1);

namespace Rector\DeadCode\SideEffect;

use Nette\Utils\Strings;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\Eval_;
use PhpParser\Node\Expr\Exit_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\PostDec;
use PhpParser\Node\Expr\PostInc;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Print_;
use PhpParser\Node\Expr\ShellExec;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Expr\Yield_;
use PhpParser\Node\Expr\YieldFrom;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PHPStan\Type\ObjectType;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;

final readonly class SideEffectNodeDetector
{
    /**
     * @var array<class-string<Expr>>
     */
    private const array CALL_EXPR_SIDE_EFFECT_NODE_TYPES = [
        MethodCall::class,
        New_::class,
        NullsafeMethodCall::class,
        StaticCall::class,
        Yield_::class,
        YieldFrom::class,
        Include_::class,
        Eval_::class,
        Print_::class,
        ShellExec::class,
        Exit_::class,
        Throw_::class,
    ];

    /**
     * @var array<class-string<Expr>>
     */
    private const array VARIABLE_CHANGE_NODE_TYPES = [
        Assign::class,
        AssignOp::class,
        AssignRef::class,
        PreInc::class,
        PostInc::class,
        PreDec::class,
        PostDec::class,
    ];

    public function __construct(
        private PureFunctionDetector $pureFunctionDetector,
        private BetterNodeFinder $betterNodeFinder,
        private NodeTypeResolver $nodeTypeResolver,
        private NodeNameResolver $nodeNameResolver
    ) {
    }

    public function detect(Expr $expr): bool
    {
        if ($expr instanceof Assign) {
            return true;
        }

        return (bool) $this->betterNodeFinder->findFirst($expr, $this->detectCallExpr(...));
    }

    /**
     * Includes nested changes of a variable or property, e.g. if (! ($value = $items[0])) {}
     */
    public function detectWithVariableChange(Expr $expr): bool
    {
        return $this->betterNodeFinder->findInstancesOfScoped([$expr], self::VARIABLE_CHANGE_NODE_TYPES) !== []
            || $this->detect($expr);
    }

    /**
     * @phpstan-assert-if-true Assign|AssignOp|AssignRef|PreInc|PostInc|PreDec|PostDec $node
     */
    public function isVariableChange(Node $node): bool
    {
        return array_any(
            self::VARIABLE_CHANGE_NODE_TYPES,
            static fn (string $nodeType): bool => $node instanceof $nodeType
        );
    }

    public function detectCallExpr(Node $node): bool
    {
        if (! $node instanceof Expr) {
            return false;
        }

        if ($node instanceof StaticCall && $this->isClassCallerThrowable($node)) {
            return false;
        }

        if ($node instanceof New_ && $this->isPhpParser($node)) {
            return false;
        }

        if (($node instanceof MethodCall || $node instanceof StaticCall) && $this->isTestMock($node)) {
            return false;
        }

        $exprClass = $node::class;
        if (in_array($exprClass, self::CALL_EXPR_SIDE_EFFECT_NODE_TYPES, true)) {
            return true;
        }

        if ($node instanceof FuncCall) {
            return ! $this->pureFunctionDetector->detect($node);
        }

        if ($node instanceof Variable || $node instanceof ArrayDimFetch) {
            $variable = $this->resolveVariable($node);
            // variables don't have side effects
            return ! $variable instanceof Variable;
        }

        return false;
    }

    private function isTestMock(MethodCall|StaticCall $node): bool
    {
        $objectType = new ObjectType('PHPUnit\Framework\TestCase');
        $nodeCaller = $node instanceof MethodCall ? $node->var : $node->class;

        if (! $this->nodeTypeResolver->isObjectType($nodeCaller, $objectType)) {
            return false;
        }

        return $this->nodeNameResolver->isNames($node->name, ['createMock', 'createStub']);
    }

    private function isPhpParser(New_ $new): bool
    {
        if (! $new->class instanceof FullyQualified) {
            return false;
        }

        $className = $new->class->toString();
        $namespace = Strings::before($className, '\\', 1);

        return $namespace === 'PhpParser';
    }

    private function isClassCallerThrowable(StaticCall $staticCall): bool
    {
        $class = $staticCall->class;
        if (! $class instanceof Name) {
            return false;
        }

        $throwableType = new ObjectType('Throwable');
        $type = new ObjectType($class->toString());

        return $throwableType->isSuperTypeOf($type)
            ->yes();
    }

    private function resolveVariable(ArrayDimFetch|Variable $expr): ?Variable
    {
        while ($expr instanceof ArrayDimFetch) {
            $expr = $expr->var;
        }

        if (! $expr instanceof Variable) {
            return null;
        }

        return $expr;
    }
}
