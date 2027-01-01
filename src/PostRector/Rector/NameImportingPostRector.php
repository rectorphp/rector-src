<?php

declare(strict_types=1);

namespace Rector\PostRector\Rector;

use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Use_;
use Rector\CodingStyle\Node\NameImporter;
use Rector\Configuration\Option;
use Rector\Configuration\Parameter\SimpleParameterProvider;
use Rector\Naming\Naming\UseImportsResolver;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PostRector\Guard\AddUseStatementGuard;

final class NameImportingPostRector extends AbstractPostRector
{
    /**
     * @var array<Use_|GroupUse>
     */
    private array $currentUses = [];

    public function __construct(
        private readonly NameImporter $nameImporter,
        private readonly UseImportsResolver $useImportsResolver,
        private readonly AddUseStatementGuard $addUseStatementGuard
    ) {
    }

    /**
     * @return Stmt[]
     */
    public function beforeTraverse(array $nodes): array
    {
        $this->currentUses = $this->useImportsResolver->resolve();
        return $nodes;
    }

    public function enterNode(Node $node): Name|null
    {
        // e.g. class reference in an attribute created from an annotation
        if ($node instanceof Name && str_starts_with($node->toString(), '\\')) {
            $node = new FullyQualified(ltrim($node->toString(), '\\'));
        }

        if (! $node instanceof FullyQualified) {
            return null;
        }

        if (! SimpleParameterProvider::provideBoolParameter(
            Option::AUTO_IMPORT_NAMES
        ) && ! $this->isAddedClassName($node)) {
            return null;
        }

        $name = $this->nameImporter->importName($node, $this->getFile(), $this->currentUses);
        if (! $name instanceof Name) {
            return null;
        }

        $this->addRectorClassWithLine($node);

        return $name;
    }

    /**
     * Names added by rules have no position in the original file
     */
    private function isAddedClassName(FullyQualified $fullyQualified): bool
    {
        return $fullyQualified->getStartTokenPos() === -1
            && count($fullyQualified->getParts()) > 1
            && $fullyQualified->getAttribute(AttributeKey::IS_FUNCCALL_NAME) !== true
            && $fullyQualified->getAttribute(AttributeKey::IS_CONSTFETCH_NAME) !== true;
    }

    /**
     * @param Stmt[] $stmts
     */
    public function shouldTraverse(array $stmts): bool
    {
        return $this->addUseStatementGuard->shouldTraverse($stmts, $this->getFile());
    }
}
