<?php

declare(strict_types=1);

namespace Rector\PostRector\Rector;

use Nette\Utils\Strings;
use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt\Declare_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Nop;
use PhpParser\Node\Stmt\Use_;
use PhpParser\Node\UseItem;
use PhpParser\NodeVisitor;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpDocParser\NodeTraverser\SimpleCallableNodeTraverser;
use Rector\PhpParser\Node\FileNode;
use Rector\ValueObject\Application\File;

final class UnusedImportRemovingPostRector extends AbstractPostRector
{
    private ?File $usedNamesFile = null;

    /**
     * @var array<int, array{version: int, names: array{string[], string[]}}>
     */
    private array $usedNamesCache = [];

    public function __construct(
        private readonly SimpleCallableNodeTraverser $simpleCallableNodeTraverser,
        private readonly PhpDocInfoFactory $phpDocInfoFactory,
    ) {
    }

    public function enterNode(Node $node): ?Node
    {
        if (! $node instanceof Namespace_ && ! $node instanceof FileNode) {
            return null;
        }

        // no use import at this level → nothing to remove, skip the full name resolution walks
        if (! $this->hasUseStmt($node->stmts)) {
            return null;
        }

        $hasChanged = false;
        $namespaceOriginalCase = $node instanceof Namespace_ && $node->name instanceof Name
            ? $node->name->toString()
            : null;
        [$classNames, $functionAndConstNames] = $this->resolveUsedPhpAndDocNames($node);
        $allNames = [...$classNames, ...$functionAndConstNames];
        $classNamesInLowerCase = array_map(strtolower(...), $classNames);
        $allNamesInLowerCase = array_map(strtolower(...), $allNames);

        $firstStmtKey = 0;
        foreach ($node->stmts as $key => $stmt) {
            if ($stmt instanceof Declare_ && $key === 0) {
                ++$firstStmtKey;
            }

            if (! $stmt instanceof Use_) {
                continue;
            }

            if ($stmt->uses === [] || $allNames === []) {
                unset($node->stmts[$key]);
                $hasChanged = true;

                continue;
            }

            $isCaseSensitive = $stmt->type === Use_::TYPE_CONSTANT;
            $names = match ($stmt->type) {
                Use_::TYPE_CONSTANT => $allNames,
                // a short function or constant name never resolves through a class import
                Use_::TYPE_NORMAL => $classNamesInLowerCase,
                default => $allNamesInLowerCase,
            };
            $namespaceName = $namespaceOriginalCase === null
                ? null
                : ($isCaseSensitive
                        ? $namespaceOriginalCase
                        : strtolower($namespaceOriginalCase));

            foreach ($stmt->uses as $useUseKey => $useUse) {
                if ($this->isUseImportUsed($useUse, $isCaseSensitive, $names, $namespaceName)) {
                    continue;
                }

                unset($stmt->uses[$useUseKey]);
                $hasChanged = true;
            }

            if ($stmt->uses === []) {
                $comments = $node->stmts[$key]->getComments();

                if ($key === $firstStmtKey && $comments !== []) {
                    $node->stmts[$key] = new Nop();
                    $node->stmts[$key]->setAttribute(AttributeKey::COMMENTS, $comments);
                } else {
                    unset($node->stmts[$key]);
                }
            }
        }

        if ($hasChanged === false) {
            return null;
        }

        $this->addRectorClassWithLine($node);
        $node->stmts = array_values($node->stmts);
        return $node;
    }

    /**
     * @param Node[] $stmts
     */
    private function hasUseStmt(array $stmts): bool
    {
        return array_any($stmts, fn (Node $stmt): bool => $stmt instanceof Use_);
    }

    /**
     * Single walk that collects both the referenced PHP names and the docblock class names,
     * so the file stmts are traversed once instead of twice.
     *
     * @return array{string[], string[]} class names, then short function and constant names
     */
    private function findUsedNames(Namespace_|FileNode $rootNode): array
    {
        // the root node's own docblock (the former doc walk traversed the root node, not just its stmts)
        $names = $this->resolveDocBlockNames($rootNode);
        $functionAndConstNames = [];
        $functionOrConstName = null;

        $this->simpleCallableNodeTraverser->traverseNodesWithCallable($rootNode->stmts, function (Node $node) use (
            &$names,
            &$functionAndConstNames,
            &$functionOrConstName
        ): int|null {
            // collect the node's docblock first, so a Use_ node's own doc is still read before we stop descending
            $names = [...$names, ...$this->resolveDocBlockNames($node)];

            if ($node instanceof Use_) {
                return NodeVisitor::DONT_TRAVERSE_CURRENT_AND_CHILDREN;
            }

            if ($node instanceof FuncCall || $node instanceof ConstFetch) {
                $functionOrConstName = $node->name;
                return null;
            }

            if (! $node instanceof Name) {
                return null;
            }

            $usedName = $node;
            if ($node instanceof FullyQualified) {
                $originalName = $node->getAttribute(AttributeKey::ORIGINAL_NAME);

                if ($originalName instanceof Name) {
                    // collect original Name as cover namespaced used
                    $usedName = $originalName;
                }
            }

            if ($node === $functionOrConstName && count($usedName->getParts()) === 1) {
                $functionAndConstNames[] = $usedName->toString();
                return null;
            }

            $names[] = $usedName->toString();
            return null;
        });

        return [$names, $functionAndConstNames];
    }

    /**
     * @return string[]
     */
    private function resolveDocBlockNames(Node $node): array
    {
        $comments = $node->getComments();
        if ($comments === []) {
            return [];
        }

        $docs = array_filter($comments, static fn (Comment $comment): bool => $comment instanceof Doc);
        if ($docs === []) {
            return [];
        }

        $names = [];
        $totalDocs = count($docs);
        foreach ($docs as $doc) {
            $nodeToCheck = $totalDocs === 1 ? $node : clone $node;
            if ($totalDocs > 1) {
                $nodeToCheck->setDocComment($doc);
            }

            $phpDocInfo = $this->phpDocInfoFactory->createFromNodeOrEmpty($nodeToCheck);
            $names = [...$names, ...$phpDocInfo->getAnnotationClassNames()];

            $constFetchNodeNames = $phpDocInfo->getConstFetchNodeClassNames();
            $names = [...$names, ...$constFetchNodeNames];

            $genericTagClassNames = $phpDocInfo->getGenericTagClassNames();
            $names = [...$names, ...$genericTagClassNames];

            $inlineGenericUsesTagClassNames = $phpDocInfo->getInlineGenericUsesTagClassNames();
            $names = [...$names, ...$inlineGenericUsesTagClassNames];

            $arrayItemTagClassNames = $phpDocInfo->getArrayItemNodeClassNames();
            $names = [...$names, ...$arrayItemTagClassNames];
        }

        return $names;
    }

    /**
     * @return array{string[], string[]}
     */
    private function resolveUsedPhpAndDocNames(Namespace_|FileNode $rootNode): array
    {
        // the referenced names only change with a new stmts version, while the post-rector chain
        // re-runs this node across convergence iterations, so cache per (file, version)
        $file = $this->getFile();
        if ($file !== $this->usedNamesFile) {
            $this->usedNamesFile = $file;
            $this->usedNamesCache = [];
        }

        $version = $file->getNewStmtsVersion();
        $objectId = spl_object_id($rootNode);

        $cached = $this->usedNamesCache[$objectId] ?? null;
        if ($cached !== null && $cached['version'] === $version) {
            return $cached['names'];
        }

        $names = array_map(array_unique(...), $this->findUsedNames($rootNode));
        $this->usedNamesCache[$objectId] = [
            'version' => $version,
            'names' => $names,
        ];

        return $names;
    }

    /**
     * @param string[] $names
     */
    private function isUseImportUsed(
        UseItem $useItem,
        bool $isCaseSensitive,
        array $names,
        ?string $namespaceName
    ): bool {
        $comparedName = $useItem->alias instanceof Identifier
            ? $useItem->alias->toString()
            : $useItem->name->toString();

        if (! $isCaseSensitive) {
            $comparedName = strtolower($comparedName);
        }

        if (in_array($comparedName, $names, true)) {
            return true;
        }

        $lastName = Strings::after($comparedName, '\\', -1);
        $namespacedPrefix = $lastName . '\\';

        if ($namespacedPrefix === '\\') {
            $namespacedPrefix = $comparedName . '\\';
        }

        // match partial import
        foreach ($names as $name) {
            if (str_starts_with($name, '\\')) {
                continue;
            }

            if ($this->isSubNamespace($name, $comparedName, $namespacedPrefix)) {
                return true;
            }

            if (! str_starts_with($name, $lastName . '\\')) {
                if (str_starts_with($name, $comparedName . '\\')) {
                    return true;
                }

                continue;
            }

            if ($namespaceName === null) {
                return true;
            }

            if (! str_starts_with($name, $namespaceName . '\\')) {
                return true;
            }
        }

        return false;
    }

    private function isSubNamespace(string $name, string $comparedName, string $namespacedPrefix): bool
    {
        // a partially qualified name like "Foo\Bar" resolves through the import of its first
        // segment, never through an import whose tail it happens to match, so only a single
        // segment name (the imported short name) may be matched against the import's tail here
        if (! str_contains($name, '\\') && str_ends_with($comparedName, '\\' . $name)) {
            return true;
        }

        if (str_starts_with($name, $namespacedPrefix)) {
            $subNamespace = substr($name, strlen($namespacedPrefix));
            return ! str_contains($subNamespace, '\\');
        }

        return false;
    }
}
