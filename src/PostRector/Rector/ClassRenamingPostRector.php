<?php

declare(strict_types=1);

namespace Rector\PostRector\Rector;

use Nette\Utils\Strings;
use PhpParser\Comment;
use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\NodeFinder;
use PhpParser\NodeVisitor;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Configuration\RenamedClassesDataCollector;
use Rector\PhpParser\Node\FileNode;
use Rector\PostRector\Guard\AddUseStatementGuard;
use Rector\Renaming\Collector\RenamedNameCollector;

final class ClassRenamingPostRector extends AbstractPostRector
{
    /**
     * @var array<string, string>
     */
    private array $oldToNewClasses = [];

    public function __construct(
        private readonly RenamedClassesDataCollector $renamedClassesDataCollector,
        private readonly RenamedNameCollector $renamedNameCollector,
        private readonly AddUseStatementGuard $addUseStatementGuard,
    ) {
    }

    public function enterNode(Node $node): FileNode|int
    {
        // the FileNode resolves the namespace-or-file placement internally
        if ($node instanceof FileNode) {
            // keep only the uses that were actually renamed
            $removedUses = array_filter(
                $this->renamedClassesDataCollector->getOldClasses(),
                $this->renamedNameCollector->has(...)
            );

            // names that were not renamed are not imported again without auto import
            if (! SimpleParameterProvider::provideBoolParameter(Option::AUTO_IMPORT_NAMES)) {
                $removedUses = array_filter(
                    $removedUses,
                    fn (string $removedUse): bool => ! $this->isStillUsed($node, $removedUse)
                );
            }

            if ($node->removeImports($removedUses)) {
                $this->addRectorClassWithLine($node);
            }

            $this->renamedNameCollector->reset();

            return $node;
        }

        // nothing else to handle here, as the first node we'll hit is handled above
        return NodeVisitor::STOP_TRAVERSAL;
    }

    public function shouldTraverse(array $stmts): bool
    {
        $this->oldToNewClasses = $this->renamedClassesDataCollector->getOldToNewClasses();

        if ($this->oldToNewClasses === []) {
            return false;
        }

        return $this->addUseStatementGuard->shouldTraverse($stmts, $this->getFile());
    }

    private function isStillUsed(FileNode $fileNode, string $className): bool
    {
        $newClassName = $this->renamedClassesDataCollector->matchNewClass($className);

        $shortNames = [];
        foreach ($fileNode->getUses() as $use) {
            foreach ($use->uses as $useUse) {
                if (strcasecmp($useUse->name->toString(), $className) === 0) {
                    $shortNames[] = preg_quote($useUse->getAlias()->toString(), '#');
                }
            }
        }

        if ($shortNames === []) {
            return false;
        }

        // the short name in a docblock tag, e.g. "@see SomeClass::run()"
        $docblockRegex = '#@[^\n]*(?<![\w\\\\$])(' . implode('|', $shortNames) . ')(?!\w)#i';

        $nodeFinder = new NodeFinder();
        $usedNode = $nodeFinder->findFirst($fileNode->stmts, static function (Node $node) use (
            $className,
            $newClassName,
            $docblockRegex
        ): bool {
            // the new name can differ in case only
            if ($node instanceof FullyQualified
                && $node->toString() !== $newClassName
                && strcasecmp($node->toString(), $className) === 0) {
                return true;
            }

            return array_any(
                $node->getComments(),
                static fn (Comment $comment): bool => $comment instanceof Doc && Strings::match(
                    $comment->getText(),
                    $docblockRegex
                ) !== null
            );
        });

        return $usedNode instanceof Node;
    }
}
