<?php

declare(strict_types=1);

namespace Rector\CodingStyle\Node;

use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Use_;
use Rector\CodingStyle\ClassNameImport\ClassNameImportSkipper;
use Rector\CodingStyle\ClassNameImport\PartialNameImporter;
use Rector\Naming\Naming\AliasNameResolver;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\FileNode;
use Rector\StaticTypeMapper\PhpParser\FullyQualifiedNodeMapper;
use Rector\StaticTypeMapper\ValueObject\Type\FullyQualifiedObjectType;
use Rector\ValueObject\Application\File;

final readonly class NameImporter
{
    public function __construct(
        private ClassNameImportSkipper $classNameImportSkipper,
        private FullyQualifiedNodeMapper $fullyQualifiedNodeMapper,
        private AliasNameResolver $aliasNameResolver,
        private PartialNameImporter $partialNameImporter
    ) {
    }

    /**
     * @param array<Use_|GroupUse> $currentUses
     */
    public function importName(FullyQualified $fullyQualified, File $file, array $currentUses): ?Name
    {
        if ($this->isPartialImport($fullyQualified)) {
            return $this->importPartialName($fullyQualified, $file);
        }

        if ($this->isWrittenPartially($fullyQualified, $file)) {
            return null;
        }

        if ($this->classNameImportSkipper->shouldSkipName($fullyQualified, $currentUses)) {
            return null;
        }

        $staticType = $this->fullyQualifiedNodeMapper->mapToPHPStan($fullyQualified);
        if (! $staticType instanceof FullyQualifiedObjectType) {
            return null;
        }

        return $this->importNameAndCollectNewUseStatement($file, $fullyQualified, $staticType, $currentUses);
    }

    /**
     * Keep names written under an imported namespace, e.g. "Node\Expr\Assign" with "use PhpParser\Node;"
     */
    private function isWrittenPartially(FullyQualified $fullyQualified, File $file): bool
    {
        $fileNode = $file->getFileNode();
        if (! $fileNode instanceof FileNode) {
            return false;
        }

        // the original name cannot be used here, as nodes copied from another file keep it
        $oldTokens = $file->getOldTokens();
        $writtenName = ($oldTokens[$fullyQualified->getStartTokenPos()] ?? null)?->text;

        return $writtenName !== null && $fileNode->isPartiallyImported($writtenName, $fullyQualified->toString());
    }

    private function isPartialImport(FullyQualified $fullyQualified): bool
    {
        if (! $this->partialNameImporter->isPartialImport($fullyQualified->toString())) {
            return false;
        }

        // only classes are imported partially
        return $fullyQualified->getAttribute(AttributeKey::IS_FUNCCALL_NAME) !== true
            && $fullyQualified->getAttribute(AttributeKey::IS_CONSTFETCH_NAME) !== true;
    }

    private function importPartialName(FullyQualified $fullyQualified, File $file): ?Name
    {
        // keep explicit alias
        $staticType = $this->fullyQualifiedNodeMapper->mapToPHPStan($fullyQualified);
        if (! $staticType instanceof FullyQualifiedObjectType) {
            return null;
        }

        // the original name cannot be used here, as nodes copied from another file keep it
        $oldTokens = $file->getOldTokens();
        $writtenName = ($oldTokens[$fullyQualified->getStartTokenPos()] ?? null)?->text;
        if ($writtenName === null || ! str_ends_with('\\' . $fullyQualified->toString(), '\\' . $writtenName)) {
            $writtenName = $fullyQualified->toCodeString();
        }

        $partialName = $this->partialNameImporter->importName($file, $fullyQualified->toString(), $writtenName);
        if ($partialName === null) {
            return null;
        }

        $name = new Name($partialName);
        $name->setAttribute(AttributeKey::NAMESPACED_NAME, $fullyQualified->toString());

        return $name;
    }

    /**
     * @param array<Use_|GroupUse> $currentUses
     */
    private function resolveNameInUse(FullyQualified $fullyQualified, array $currentUses): ?Name
    {
        $aliasName = $this->aliasNameResolver->resolveByName($fullyQualified, $currentUses);
        if (is_string($aliasName)) {
            return new Name($aliasName);
        }

        if (substr_count($fullyQualified->toCodeString(), '\\') === 1) {
            return null;
        }

        $lastName = $fullyQualified->getLast();
        foreach ($currentUses as $currentUse) {
            foreach ($currentUse->uses as $useUse) {
                if ($useUse->name->getLast() !== $lastName) {
                    continue;
                }

                if ($useUse->alias instanceof Identifier && $useUse->alias->toString() !== $lastName) {
                    return new Name($lastName);
                }
            }
        }

        return null;
    }

    /**
     * @param array<Use_|GroupUse> $currentUses
     */
    private function importNameAndCollectNewUseStatement(
        File $file,
        FullyQualified $fullyQualified,
        FullyQualifiedObjectType $fullyQualifiedObjectType,
        array $currentUses
    ): ?Name {
        // make use of existing use import
        $nameInUse = $this->resolveNameInUse($fullyQualified, $currentUses);
        if ($nameInUse instanceof Name) {
            $nameInUse->setAttribute(AttributeKey::NAMESPACED_NAME, $fullyQualified->toString());
            return $nameInUse;
        }

        // the same end is already imported → skip
        if ($this->classNameImportSkipper->shouldSkipNameForFullyQualifiedObjectType(
            $file,
            $fullyQualified,
            $fullyQualifiedObjectType
        )) {
            return null;
        }

        $fileNode = $file->getFileNode();
        if (! $fileNode instanceof FileNode) {
            return null;
        }

        $pendingImports = $fileNode->getPendingImports();
        if ($pendingImports->isShortImported($fullyQualifiedObjectType)) {
            if ($pendingImports->isImportShortable($fullyQualifiedObjectType)) {
                return $fullyQualifiedObjectType->getShortNameNode();
            }

            return null;
        }

        $this->addUseImport($fileNode, $fullyQualified, $fullyQualifiedObjectType);
        $name = $fullyQualifiedObjectType->getShortNameNode();

        $oldTokens = $file->getOldTokens();
        $startTokenPos = $fullyQualified->getStartTokenPos();

        if (! isset($oldTokens[$startTokenPos])) {
            return $name;
        }

        $tokenShortName = $oldTokens[$startTokenPos];
        if (str_starts_with($tokenShortName->text, '\\')) {
            return $name;
        }

        if (str_contains($tokenShortName->text, '\\')) {
            return $name;
        }

        if ($name->toString() !== $tokenShortName->text) {
            return $name;
        }

        return null;
    }

    private function addUseImport(
        FileNode $fileNode,
        FullyQualified $fullyQualified,
        FullyQualifiedObjectType $fullyQualifiedObjectType
    ): void {
        if ($fileNode->hasImport($fullyQualifiedObjectType)) {
            return;
        }

        $pendingImports = $fileNode->getPendingImports();
        if ($fullyQualified->getAttribute(AttributeKey::IS_FUNCCALL_NAME) === true) {
            $pendingImports->addFunctionUseImport($fullyQualifiedObjectType);
        } elseif ($fullyQualified->getAttribute(AttributeKey::IS_CONSTFETCH_NAME) === true) {
            $pendingImports->addConstantUseImport($fullyQualifiedObjectType);
        } else {
            $pendingImports->addUseImport($fullyQualifiedObjectType);
        }
    }
}
