<?php

declare(strict_types=1);

namespace Rector\CodeQuality\Rector\If_;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\BinaryOp;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\Empty_;
use PhpParser\Node\Expr\Instanceof_;
use PhpParser\Node\Expr\Isset_;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\While_;
use PHPStan\Type\ObjectType;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\UnionType;
use Rector\CodeQuality\NodeAnalyzer\ExplicitBoolConditionResolver;
use Rector\CodeQuality\ValueObject\ExplicitBoolCondition;
use Rector\PhpParser\Node\NullableObjectToInstanceofFactory;
use Rector\PhpParser\Node\Value\ValueResolver;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\TypeDeclaration\TypeAnalyzer\NullableTypeAnalyzer;

/**
 * @see \Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\ExplicitNullableObjectInstanceRectorTest
 */
final class ExplicitNullableObjectInstanceRector extends AbstractRector
{
    public function __construct(
        private readonly ExplicitBoolConditionResolver $explicitBoolConditionResolver,
        private readonly NullableTypeAnalyzer $nullableTypeAnalyzer,
        private readonly ValueResolver $valueResolver,
        private readonly NullableObjectToInstanceofFactory $nullableObjectToInstanceofFactory,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Make implicit nullable object checks explicit with instanceof', [
            new CodeSample(
                <<<'CODE_SAMPLE'
final class SomeController
{
    public function run(?\stdClass $item)
    {
        if (!$item) {
            return 'empty';
        }

        if ($item === null) {
            return 'empty';
        }
    }
}
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
final class SomeController
{
    public function run(?\stdClass $item)
    {
        if (!$item instanceof \stdClass) {
            return 'empty';
        }

        if (!$item instanceof \stdClass) {
            return 'empty';
        }
    }
}
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [
            If_::class,
            ElseIf_::class,
            Ternary::class,
            Identical::class,
            NotIdentical::class,
            Empty_::class,
            BooleanNot::class,
            While_::class,
            Do_::class,
            BooleanAnd::class,
            BooleanOr::class,
        ];
    }

    /**
     * @param If_|ElseIf_|Ternary|Identical|NotIdentical|Empty_|BooleanNot|While_|Do_|BooleanAnd|BooleanOr $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node instanceof BooleanAnd || $node instanceof BooleanOr) {
            return $this->refactorBinaryOp($node);
        }

        if ($node instanceof Identical || $node instanceof NotIdentical) {
            return $this->refactorNullCompare($node);
        }

        if ($node instanceof Empty_ || $node instanceof BooleanNot) {
            return $this->refactorEmpty($node);
        }

        if ($node instanceof While_ || $node instanceof Do_) {
            return $this->refactorLoop($node);
        }

        if ($node instanceof If_ || $node instanceof ElseIf_ || $node instanceof Ternary) {
            return $this->refactorExplicitBool($node);
        }

        return null;
    }

    /**
     * @template TNode of If_|ElseIf_|Ternary
     * @param TNode $node
     * @return TNode|null
     */
    private function refactorExplicitBool(If_|ElseIf_|Ternary $node): If_|ElseIf_|Ternary|null
    {
        $explicitBoolCondition = $this->explicitBoolConditionResolver->resolve($node);
        if (! $explicitBoolCondition instanceof ExplicitBoolCondition) {
            return null;
        }

        $expr = $explicitBoolCondition->getConditionNode();

        $exprType = $this->nodeTypeResolver->getNativeType($expr);
        if (! $exprType instanceof UnionType) {
            return null;
        }

        $objectType = TypeCombinator::removeNull($exprType);
        if (! $objectType instanceof ObjectType || $this->mayBeFalse($objectType)) {
            return null;
        }

        $node->cond = $this->nullableObjectToInstanceofFactory->create(
            $expr,
            $objectType,
            $explicitBoolCondition->isNegated()
        );

        return $node;
    }

    private function refactorNullCompare(Identical|NotIdentical $node): BooleanNot|Instanceof_|null
    {
        $expr = $this->matchNullComparedExpr($node);
        if (! $expr instanceof Expr) {
            return null;
        }

        $nullableObjectType = $this->nullableTypeAnalyzer->resolveNullableObjectType($expr);
        if (! $nullableObjectType instanceof ObjectType) {
            return null;
        }

        return $this->nullableObjectToInstanceofFactory->create($expr, $nullableObjectType, $node instanceof Identical);
    }

    private function refactorEmpty(Empty_|BooleanNot $node): BooleanNot|Instanceof_|null
    {
        if ($node instanceof BooleanNot) {
            if (! $node->expr instanceof Empty_) {
                return null;
            }

            $isNegated = true;
            $empty = $node->expr;
        } else {
            $empty = $node;
            $isNegated = false;
        }

        if ($empty->expr instanceof ArrayDimFetch) {
            return null;
        }

        $scope = ScopeFetcher::fetch($node);

        $exprType = $scope->getNativeType($empty->expr);
        if (! $exprType instanceof UnionType) {
            return null;
        }

        $exprType = TypeCombinator::removeNull($exprType);
        if (! $exprType instanceof ObjectType || $this->mayBeFalse($exprType)) {
            return null;
        }

        return $this->nullableObjectToInstanceofFactory->create($empty->expr, $exprType, ! $isNegated);
    }

    /**
     * @template TLoop of While_|Do_
     * @param TLoop $node
     * @return TLoop|null
     */
    private function refactorLoop(While_|Do_ $node): While_|Do_|null
    {
        if ($node->cond instanceof Assign) {
            return null;
        }

        // "!== null" conditions are handled by the NotIdentical node type
        if ($node->cond instanceof NotIdentical || $node->cond instanceof Identical) {
            return null;
        }

        $condNullableObjectType = $this->nullableTypeAnalyzer->resolveNullableObjectType($node->cond);
        if (! $condNullableObjectType instanceof ObjectType || $this->mayBeFalse($condNullableObjectType)) {
            return null;
        }

        $node->cond = $this->nullableObjectToInstanceofFactory->create($node->cond, $condNullableObjectType, false);

        return $node;
    }

    private function matchNullComparedExpr(Identical|NotIdentical $binaryOp): ?Expr
    {
        if ($this->valueResolver->isNull($binaryOp->left)) {
            return $binaryOp->right;
        }

        if ($this->valueResolver->isNull($binaryOp->right)) {
            return $binaryOp->left;
        }

        return null;
    }

    private function refactorBinaryOp(BooleanAnd|BooleanOr $node): ?Node
    {
        if ($node->left instanceof Assign || $node->right instanceof Assign) {
            return null;
        }

        if ($node instanceof BooleanOr) {
            return $this->processNegationBooleanOr($node);
        }

        return $this->processNullableInstance($node);
    }

    /**
     * @template TBinaryOp of BooleanAnd|BooleanOr
     * @param TBinaryOp $node
     * @return TBinaryOp|null
     */
    private function processNullableInstance(BooleanAnd|BooleanOr $node): null|BooleanAnd|BooleanOr
    {
        $hasChanged = false;

        $leftNullableObjectType = $this->resolveNullableObjectType($node->left);
        if ($leftNullableObjectType instanceof ObjectType) {
            $node->left = $this->nullableObjectToInstanceofFactory->create($node->left, $leftNullableObjectType, false);
            $hasChanged = true;
        }

        $rightNullableObjectType = $this->resolveNullableObjectType($node->right);
        if ($rightNullableObjectType instanceof ObjectType) {
            $node->right = $this->nullableObjectToInstanceofFactory->create($node->right, $rightNullableObjectType, false);
            $hasChanged = true;
        }

        if ($hasChanged) {
            return $node;
        }

        return null;
    }

    private function processNegationBooleanOr(BooleanOr $booleanOr): ?BooleanOr
    {
        $hasChanged = false;
        if ($booleanOr->left instanceof BooleanNot) {
            $nullableObjectType = $this->resolveNullableObjectType($booleanOr->left->expr);

            if ($nullableObjectType instanceof ObjectType) {
                $booleanOr->left->expr = $this->nullableObjectToInstanceofFactory->create($booleanOr->left->expr, $nullableObjectType, false);
                $hasChanged = true;
            }
        }

        if ($booleanOr->right instanceof BooleanNot) {
            $nullableObjectType = $this->resolveNullableObjectType($booleanOr->right->expr);

            if ($nullableObjectType instanceof ObjectType) {
                $booleanOr->right->expr = $this->nullableObjectToInstanceofFactory->create($booleanOr->right->expr, $nullableObjectType, false);
                $hasChanged = true;
            }
        }

        if ($hasChanged) {
            return $booleanOr;
        }

        return $this->processNullableInstance($booleanOr);
    }

    private function resolveNullableObjectType(Expr $expr): ?ObjectType
    {
        // cheap bail - bool/scalar-shaped operands can never be a nullable object,
        // skip the costly native type resolution for them (e.g. chained "$a && $b && $c")
        if ($this->isNeverNullableObject($expr)) {
            return null;
        }

        $nullableObjectType = $this->nullableTypeAnalyzer->resolveNullableObjectType($expr);
        if ($nullableObjectType instanceof ObjectType && $this->mayBeFalse($nullableObjectType)) {
            return null;
        }

        return $nullableObjectType;
    }

    /**
     * An empty SimpleXMLElement and a GMP or BcMath\Number of 0 are false, so their truthiness is not the same as not being null
     */
    private function mayBeFalse(ObjectType $objectType): bool
    {
        foreach (['SimpleXMLElement', 'GMP', 'BcMath\Number'] as $className) {
            $classObjectType = new ObjectType($className);

            if ($classObjectType->isSuperTypeOf($objectType)->yes() || $objectType->isSuperTypeOf($classObjectType)->yes()) {
                return true;
            }
        }

        return false;
    }

    private function isNeverNullableObject(Expr $expr): bool
    {
        return $expr instanceof BinaryOp
            || $expr instanceof BooleanNot
            || $expr instanceof Instanceof_
            || $expr instanceof Empty_
            || $expr instanceof Isset_;
    }
}
