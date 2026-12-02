<?php

declare(strict_types=1);

namespace Rector\Caching\Detector;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\ClassLike;
use PHPStan\PhpDocParser\Ast\Node as PhpDocNode;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ReflectionProvider;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfo;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\NodeNameResolver\NodeNameResolver;
use Rector\NodeTypeResolver\NodeTypeResolver;
use Rector\PhpParser\Node\BetterNodeFinder;
use Rector\StaticTypeMapper\StaticTypeMapper;
use Rector\ValueObject\Application\File;
use Throwable;

/**
 * Resolves files of classes the file depends on, as their change can change this file result:
 * its parents, interfaces and traits, and the classes it names, calls or references in PHPDoc,
 * each with their own parents, interfaces and traits
 *
 * @see \Rector\Tests\Caching\Detector\FileDependencyResolverTest
 */
final readonly class FileDependencyResolver
{
    public function __construct(
        private BetterNodeFinder $betterNodeFinder,
        private NodeNameResolver $nodeNameResolver,
        private ReflectionProvider $reflectionProvider,
        private NodeTypeResolver $nodeTypeResolver,
        private PhpDocInfoFactory $phpDocInfoFactory,
        private StaticTypeMapper $staticTypeMapper,
    ) {
    }

    /**
     * @return string[]
     */
    public function resolveDependentFilePaths(File $file): array
    {
        $dependentFilePaths = [];

        foreach ($this->resolveClassNames($file) as $className) {
            if (! $this->reflectionProvider->hasClass($className)) {
                continue;
            }

            $classReflection = $this->reflectionProvider->getClass($className);

            // best effort, a miss only means less cache invalidation
            try {
                $classReflections = [
                    $classReflection,
                    ...$classReflection->getParents(),
                    ...$classReflection->getInterfaces(),
                    // recursive: traits used by traits and by parent classes too
                    ...$classReflection->getTraits(true),
                ];
            } catch (Throwable) {
                continue;
            }

            foreach ($classReflections as $classReflection) {
                $realPath = $this->resolveRealPath($classReflection);
                if ($realPath !== null) {
                    $dependentFilePaths[$realPath] = true;
                }
            }
        }

        unset($dependentFilePaths[$this->normalizePath($file->getFilePath())]);

        return array_keys($dependentFilePaths);
    }

    /**
     * @return string[]
     */
    private function resolveClassNames(File $file): array
    {
        $classNames = [];

        $this->betterNodeFinder->find($file->getNewStmts(), function (Node $node) use (&$classNames): bool {
            foreach ($this->resolveNodeClassNames($node) as $className) {
                $classNames[$className] = true;
            }

            return false;
        });

        return array_map(strval(...), array_keys($classNames));
    }

    /**
     * @return string[]
     */
    private function resolveNodeClassNames(Node $node): array
    {
        $classNames = [];

        // best effort, a miss only means less cache invalidation
        try {
            if ($node instanceof ClassLike || $node instanceof Name) {
                $classNames[] = (string) $this->nodeNameResolver->getName($node);
            }

            // e.g. the class a method is called on
            if ($node instanceof Expr) {
                $classNames = [...$classNames, ...$this->nodeTypeResolver->getType($node)->getReferencedClasses()];
            }

            if ($node->getDocComment() instanceof Doc) {
                $classNames = [...$classNames, ...$this->resolvePhpDocClassNames($node)];
            }
        } catch (Throwable) {
        }

        return $classNames;
    }

    /**
     * @return string[]
     */
    private function resolvePhpDocClassNames(Node $node): array
    {
        $phpDocInfo = $this->phpDocInfoFactory->createFromNode($node);
        if (! $phpDocInfo instanceof PhpDocInfo) {
            return [];
        }

        $classNames = [];
        foreach ($this->findIdentifierTypeNodes($phpDocInfo->getPhpDocNode()) as $identifierTypeNode) {
            $type = $this->staticTypeMapper->mapPHPStanPhpDocTypeNodeToPHPStanType($identifierTypeNode, $node);
            $classNames = [...$classNames, ...$type->getReferencedClasses()];
        }

        return $classNames;
    }

    /**
     * @return IdentifierTypeNode[]
     */
    private function findIdentifierTypeNodes(mixed $value): array
    {
        if ($value instanceof IdentifierTypeNode) {
            return [$value];
        }

        // public properties only: the node attributes hold the parent node, which would loop forever
        if ($value instanceof PhpDocNode) {
            $value = get_object_vars($value);
        }

        if (is_array($value)) {
            $identifierTypeNodes = [];
            foreach ($value as $childValue) {
                $identifierTypeNodes = [...$identifierTypeNodes, ...$this->findIdentifierTypeNodes($childValue)];
            }

            return $identifierTypeNodes;
        }

        return [];
    }

    private function resolveRealPath(ClassReflection $classReflection): ?string
    {
        $fileName = $classReflection->getFileName();
        if ($fileName === null) {
            return null;
        }

        // skip files outside the disk, e.g. stubs inside phpstan.phar - they can't be hashed back
        $realPath = realpath($fileName);

        return $realPath !== false ? $realPath : null;
    }

    private function normalizePath(string $filePath): string
    {
        $realPath = realpath($filePath);

        return $realPath !== false ? $realPath : $filePath;
    }
}
