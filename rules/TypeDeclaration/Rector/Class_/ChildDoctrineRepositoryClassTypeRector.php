<?php

declare(strict_types=1);

namespace Rector\TypeDeclaration\Rector\Class_;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\NullableType;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Return_;
use PHPStan\PhpDocParser\Ast\PhpDoc\ExtendsTagValueNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\ReturnTagValueNode;
use PHPStan\PhpDocParser\Ast\Type\ArrayTypeNode;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use PHPStan\Type\ObjectType;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfo;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\Comments\NodeDocBlock\DocBlockUpdater;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\PhpParser\Node\Value\ValueResolver;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;
use Rector\TypeDeclaration\NodeAnalyzer\ReturnAnalyzer;

/**
 * @see \Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\ChildDoctrineRepositoryClassTypeRectorTest
 */
final class ChildDoctrineRepositoryClassTypeRector extends AbstractRector
{
    public function __construct(
        private readonly PhpDocInfoFactory $phpDocInfoFactory,
        private readonly BetterNodeFinder $betterNodeFinder,
        private readonly ReturnAnalyzer $returnAnalyzer,
        private readonly ValueResolver $valueResolver,
        private readonly DocBlockUpdater $docBlockUpdater
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Add return type to classes that extend Doctrine\ORM\EntityRepository based on return Doctrine method names',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use Doctrine\ORM\EntityRepository;

/**
 * @extends EntityRepository<SomeType>
 */
final class SomeRepository extends EntityRepository
{
    public function getActiveItem()
    {
        return $this->findOneBy([
            'something'
        ]);
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
use Doctrine\ORM\EntityRepository;

/**
 * @extends EntityRepository<SomeType>
 */
final class SomeRepository extends EntityRepository
{
    public function getActiveItem(): ?SomeType
    {
        return $this->findOneBy([
            'something'
        ]);
    }
}
CODE_SAMPLE
                ),

            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        // entity type is resolved from the @extends docblock, bail early when absent
        if (! $node->getDocComment() instanceof Doc) {
            return null;
        }

        if (! $this->isObjectType($node, new ObjectType('Doctrine\ORM\EntityRepository'))) {
            return null;
        }

        $entityClassName = $this->resolveEntityClassnameFromPhpDoc($node);
        if ($entityClassName === null) {
            return null;
        }

        $hasChanged = false;

        foreach ($node->getMethods() as $classMethod) {
            if ($this->shouldSkipClassMethod($classMethod)) {
                continue;
            }

            $returnedExprs = $this->resolveReturnedExprs($classMethod);
            if ($returnedExprs === []) {
                continue;
            }

            if ($this->isAlwaysEntityOrNull($returnedExprs)) {
                $classMethod->returnType = $this->createNullableType($entityClassName);
                $hasChanged = true;
            } elseif ($this->isAlwaysEntityArray($returnedExprs)) {
                $classMethod->returnType = new Identifier('array');
                // add docblock with type

                $classMethodPhpDocInfo = $this->phpDocInfoFactory->createFromNodeOrEmpty($classMethod);

                $arrayTypeNode = new ArrayTypeNode(new IdentifierTypeNode($entityClassName));
                $classMethodPhpDocInfo->addTagValueNode(new ReturnTagValueNode($arrayTypeNode, ''));

                $this->docBlockUpdater->updateRefactoredNodeWithPhpDocInfo($classMethod);
                $hasChanged = true;
            }
        }

        if ($hasChanged) {
            return $node;
        }

        return null;
    }

    private function resolveEntityClassnameFromPhpDoc(Class_ $class): ?string
    {
        $classPhpDocInfo = $this->phpDocInfoFactory->createFromNode($class);

        // we need a way to resolve entity type... 1st idea is from @extends docblock
        if (! $classPhpDocInfo instanceof PhpDocInfo) {
            return null;
        }

        $extendsTagValuePhpDocNodes = $classPhpDocInfo->getTagsByName('extends');

        if ($extendsTagValuePhpDocNodes === []) {
            return null;
        }

        $extendsTagValueNode = $extendsTagValuePhpDocNodes[0]->value;
        if (! $extendsTagValueNode instanceof ExtendsTagValueNode) {
            return null;
        }

        $genericTypeNode = $extendsTagValueNode->type;
        if (! $genericTypeNode->type instanceof IdentifierTypeNode || $genericTypeNode->type->name !== 'EntityRepository') {
            return null;
        }

        $entityGenericType = $genericTypeNode->genericTypes[0];
        if (! $entityGenericType instanceof IdentifierTypeNode) {
            return null;
        }

        // skip if value is used in generics
        if (in_array($entityGenericType->name, $classPhpDocInfo->getTemplateNames(), true)) {
            return null;
        }

        return $entityGenericType->name;
    }

    /**
     * @return Expr[]
     */
    private function resolveReturnedExprs(ClassMethod $classMethod): array
    {
        $returns = $this->betterNodeFinder->findReturnsScoped($classMethod);
        if (! $this->returnAnalyzer->hasOnlyReturnWithExpr($classMethod, $returns)) {
            return [];
        }

        return array_filter(array_map(static fn (Return_ $return): ?Expr => $return->expr, $returns));
    }

    /**
     * @param Expr[] $returnedExprs
     */
    private function isAlwaysEntityOrNull(array $returnedExprs): bool
    {
        $entityExprs = array_filter(
            $returnedExprs,
            fn (Expr $expr): bool => ! $this->valueResolver->isNull($expr)
        );

        return $entityExprs !== [] && array_all(
            $entityExprs,
            fn (Expr $expr): bool => $this->isLocalMethodCall($expr, 'findOneBy') || $this->isObjectQueryResult($expr)
        );
    }

    /**
     * @param Expr[] $returnedExprs
     */
    private function isAlwaysEntityArray(array $returnedExprs): bool
    {
        $entityArrayExprs = array_filter(
            $returnedExprs,
            fn (Expr $expr): bool => ! $this->valueResolver->isValue($expr, [])
        );

        return $entityArrayExprs !== [] && array_all(
            $entityArrayExprs,
            fn (Expr $expr): bool => $this->isLocalMethodCall($expr, 'findBy')
        );
    }

    /**
     * Another repository returns another entity
     */
    private function isLocalMethodCall(Expr $expr, string $methodName): bool
    {
        return $expr instanceof MethodCall
            && $this->isName($expr->var, 'this')
            && $this->isName($expr->name, $methodName);
    }

    /**
     * The argument is a hydration mode, e.g. to get an array
     */
    private function isObjectQueryResult(Expr $expr): bool
    {
        if (! $expr instanceof MethodCall || ! $this->isName($expr->name, 'getOneOrNullResult')) {
            return false;
        }

        if ($expr->getRawArgs() !== []) {
            return false;
        }

        // any other query can select a different entity
        while (! $this->isLocalMethodCall($expr, 'createQueryBuilder')) {
            if (! $expr instanceof MethodCall || $this->isValueSelect($expr)) {
                return false;
            }

            $expr = $expr->var;
        }

        return true;
    }

    /**
     * The result is an array with e.g. select('COUNT(p.id)'), but not with addSelect('category')
     */
    private function isValueSelect(MethodCall $methodCall): bool
    {
        if (! $this->isNames($methodCall->name, ['select', 'addSelect'])) {
            return false;
        }

        return array_any(
            $methodCall->getArgs(),
            static fn (Arg $arg): bool => ! $arg->value instanceof String_ || preg_match(
                '#^\w+$#',
                $arg->value->value
            ) !== 1
        );
    }

    private function shouldSkipClassMethod(ClassMethod $classMethod): bool
    {
        if (! $classMethod->isPublic()) {
            return true;
        }

        if ($classMethod->isStatic()) {
            return true;
        }

        return $classMethod->returnType instanceof Node;
    }

    private function createNullableType(string $entityClassName): NullableType
    {
        $name = new Name($entityClassName);
        return new NullableType($name);
    }
}
