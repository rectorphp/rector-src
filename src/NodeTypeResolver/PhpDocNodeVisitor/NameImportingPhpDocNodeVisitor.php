<?php

declare(strict_types=1);

namespace Rector\NodeTypeResolver\PhpDocNodeVisitor;

use Nette\Utils\Strings;
use PhpParser\Node as PhpParserNode;
use PHPStan\PhpDocParser\Ast\AbstractNodeVisitor;
use PHPStan\PhpDocParser\Ast\Node;
use PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode;
use PHPStan\PhpDocParser\Ast\Type\FullyQualifiedNameNode;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\Type;
use Rector\Application\Provider\CurrentFileProvider;
use Rector\BetterPhpDocParser\PhpDoc\DoctrineAnnotationTagValueNode;
use Rector\BetterPhpDocParser\PhpDoc\SpacelessPhpDocTagNode;
use Rector\BetterPhpDocParser\ValueObject\PhpDocAttributeKey;
use Rector\CodingStyle\ClassNameImport\ClassNameImportSkipper;
use Rector\CodingStyle\ClassNameImport\PartialNameImporter;
use Rector\Exception\ShouldNotHappenException;
use Rector\PhpParser\Node\FileNode;
use Rector\StaticTypeMapper\PhpDocParser\IdentifierPhpDocTypeMapper;
use Rector\StaticTypeMapper\ValueObject\Type\AliasedObjectType;
use Rector\StaticTypeMapper\ValueObject\Type\FullyQualifiedObjectType;
use Rector\StaticTypeMapper\ValueObject\Type\ShortenedObjectType;
use Rector\ValueObject\Application\File;

final class NameImportingPhpDocNodeVisitor extends AbstractNodeVisitor
{
    private ?PhpParserNode $currentPhpParserNode = null;

    private bool $hasChanged = false;

    public function __construct(
        private readonly ClassNameImportSkipper $classNameImportSkipper,
        private readonly CurrentFileProvider $currentFileProvider,
        private readonly ReflectionProvider $reflectionProvider,
        private readonly IdentifierPhpDocTypeMapper $identifierPhpDocTypeMapper,
        private readonly PartialNameImporter $partialNameImporter
    ) {
    }

    public function beforeTraverse(array $nodes): ?array
    {
        if (! $this->currentPhpParserNode instanceof PhpParserNode) {
            throw new ShouldNotHappenException('Set "$currentPhpParserNode" first');
        }

        return null;
    }

    public function enterNode(Node $node): ?Node
    {
        if ($node instanceof SpacelessPhpDocTagNode) {
            return $this->enterSpacelessPhpDocTagNode($node);
        }

        if ($node instanceof DoctrineAnnotationTagValueNode) {
            $this->processDoctrineAnnotationTagValueNode($node);
            return $node;
        }

        // e.g. from Type::toPhpDocNode(); import it the same way as a written \Foo\Bar
        if ($node instanceof FullyQualifiedNameNode) {
            $fullyQualifiedNameNode = $node;
            $node = new IdentifierTypeNode($fullyQualifiedNameNode->toCodeString());
            $node->setAttribute(
                PhpDocAttributeKey::PARENT,
                $fullyQualifiedNameNode->getAttribute(PhpDocAttributeKey::PARENT)
            );
        }

        if (! $node instanceof IdentifierTypeNode) {
            return null;
        }

        if (! $this->currentPhpParserNode instanceof PhpParserNode) {
            throw new ShouldNotHappenException();
        }

        // no \, skip early
        $isShortName = ! str_contains($node->name, '\\');
        if ($isShortName && ! $this->partialNameImporter->isEnabled()) {
            return null;
        }

        $staticType = $this->identifierPhpDocTypeMapper->mapIdentifierTypeNode($node, $this->currentPhpParserNode);
        $isAliased = $staticType instanceof AliasedObjectType;

        $staticType = $this->resolveFullyQualified($staticType);
        if (! $staticType instanceof FullyQualifiedObjectType) {
            return null;
        }

        $isPartialImport = $this->partialNameImporter->isPartialImport($staticType->getClassName());

        // only a partial import can change a short name; explicit alias is kept
        if ($isPartialImport ? $isAliased : $isShortName) {
            return null;
        }

        $file = $this->currentFileProvider->getFile();
        if (! $file instanceof File) {
            return null;
        }

        return $this->processFqnNameImport($this->currentPhpParserNode, $node, $staticType, $file);
    }

    public function setCurrentNode(PhpParserNode $phpParserNode): void
    {
        $this->hasChanged = false;
        $this->currentPhpParserNode = $phpParserNode;
    }

    public function hasChanged(): bool
    {
        return $this->hasChanged;
    }

    private function resolveFullyQualified(Type $type): ?FullyQualifiedObjectType
    {
        if ($type instanceof ShortenedObjectType || $type instanceof AliasedObjectType) {
            return new FullyQualifiedObjectType($type->getFullyQualifiedName());
        }

        if ($type instanceof FullyQualifiedObjectType) {
            return $type;
        }

        return null;
    }

    private function processFqnNameImport(
        PhpParserNode $phpParserNode,
        IdentifierTypeNode $identifierTypeNode,
        FullyQualifiedObjectType $fullyQualifiedObjectType,
        File $file
    ): ?IdentifierTypeNode {
        $parentNode = $identifierTypeNode->getAttribute(PhpDocAttributeKey::PARENT);
        if ($parentNode instanceof TemplateTagValueNode) {
            // might break
            return null;
        }

        // standardize to FQN
        if (str_starts_with($fullyQualifiedObjectType->getClassName(), '@')) {
            $fullyQualifiedObjectType = new FullyQualifiedObjectType(ltrim(
                $fullyQualifiedObjectType->getClassName(),
                '@'
            ));
        }

        $className = $fullyQualifiedObjectType->getClassName();
        if ($this->partialNameImporter->isPartialImport($className)) {
            $partialName = $this->partialNameImporter->importName(
                $file,
                $className,
                ltrim($identifierTypeNode->name, '@')
            );
            if ($partialName === null) {
                return null;
            }

            $this->hasChanged = true;
            return new IdentifierTypeNode($partialName);
        }

        if ($this->classNameImportSkipper->shouldSkipNameForFullyQualifiedObjectType(
            $file,
            $phpParserNode,
            $fullyQualifiedObjectType
        )) {
            return null;
        }

        $newNode = new IdentifierTypeNode($fullyQualifiedObjectType->getShortName());

        $fileNode = $file->getFileNode();
        if (! $fileNode instanceof FileNode) {
            return null;
        }

        $pendingImports = $fileNode->getPendingImports();

        // should skip because its already used
        if ($pendingImports->isShortImported($fullyQualifiedObjectType)
            && ! $pendingImports->isImportShortable($fullyQualifiedObjectType)) {
            return null;
        }

        if ($this->shouldImport($fileNode, $newNode, $identifierTypeNode, $fullyQualifiedObjectType)) {
            $pendingImports->addUseImport($fullyQualifiedObjectType);
            $this->hasChanged = true;

            return $newNode;
        }

        return null;
    }

    private function shouldImport(
        FileNode $fileNode,
        IdentifierTypeNode $newNode,
        IdentifierTypeNode $identifierTypeNode,
        FullyQualifiedObjectType $fullyQualifiedObjectType
    ): bool {
        if ($newNode->name === $identifierTypeNode->name) {
            return false;
        }

        if (str_starts_with($identifierTypeNode->name, '\\')) {
            if ($fullyQualifiedObjectType->getShortName() !== $fullyQualifiedObjectType->getClassName()) {
                return $fullyQualifiedObjectType->getShortName() !== ltrim($identifierTypeNode->name, '\\');
            }

            return true;
        }

        $className = $fullyQualifiedObjectType->getClassName();

        if (! $this->reflectionProvider->hasClass($className)) {
            return false;
        }

        $firstPath = Strings::before($identifierTypeNode->name, '\\' . $newNode->name);
        if ($firstPath === null) {
            return ! $fileNode->hasImport($fullyQualifiedObjectType);
        }

        if ($firstPath === '') {
            return true;
        }

        $namespaceParts = explode('\\', ltrim($firstPath, '\\'));
        if (count($namespaceParts) <= 1) {
            return false;
        }

        // keep names under an aliased import, e.g. "ORM\Cache\Region" with "use Doctrine\ORM as ORM"
        return ! $this->isAliasedImport($fileNode, $namespaceParts[0]);
    }

    private function isAliasedImport(FileNode $fileNode, string $name): bool
    {
        foreach ($fileNode->resolveUsedImportTypes() as $usedImportType) {
            if ($usedImportType instanceof AliasedObjectType && $usedImportType->getClassName() === $name) {
                return true;
            }
        }

        return false;
    }

    private function processDoctrineAnnotationTagValueNode(
        DoctrineAnnotationTagValueNode $doctrineAnnotationTagValueNode
    ): void {
        $currentPhpParserNode = $this->currentPhpParserNode;
        if (! $currentPhpParserNode instanceof PhpParserNode) {
            throw new ShouldNotHappenException();
        }

        $identifierTypeNode = $doctrineAnnotationTagValueNode->identifierTypeNode;
        $staticType = $this->identifierPhpDocTypeMapper->mapIdentifierTypeNode(
            $identifierTypeNode,
            $currentPhpParserNode
        );
        $staticType = $this->resolveFullyQualified($staticType);

        if (! $staticType instanceof FullyQualifiedObjectType) {
            return;
        }

        $file = $this->currentFileProvider->getFile();
        if (! $file instanceof File) {
            return;
        }

        $shortentedIdentifierTypeNode = $this->processFqnNameImport(
            $currentPhpParserNode,
            $identifierTypeNode,
            $staticType,
            $file
        );

        if (! $shortentedIdentifierTypeNode instanceof IdentifierTypeNode) {
            return;
        }

        $doctrineAnnotationTagValueNode->identifierTypeNode = $shortentedIdentifierTypeNode;
        $doctrineAnnotationTagValueNode->markAsChanged();
    }

    private function enterSpacelessPhpDocTagNode(
        SpacelessPhpDocTagNode $spacelessPhpDocTagNode
    ): SpacelessPhpDocTagNode|null {
        if (! $spacelessPhpDocTagNode->value instanceof DoctrineAnnotationTagValueNode) {
            return null;
        }

        // special case for doctrine annotation
        if (! str_starts_with($spacelessPhpDocTagNode->name, '@')) {
            return null;
        }

        $attributeClass = ltrim($spacelessPhpDocTagNode->name, '@\\');
        $identifierTypeNode = new IdentifierTypeNode($attributeClass);

        $currentPhpParserNode = $this->currentPhpParserNode;
        if (! $currentPhpParserNode instanceof PhpParserNode) {
            throw new ShouldNotHappenException();
        }

        $staticType = $this->identifierPhpDocTypeMapper->mapIdentifierTypeNode(
            new IdentifierTypeNode($attributeClass),
            $currentPhpParserNode
        );
        $staticType = $this->resolveFullyQualified($staticType);

        if (! $staticType instanceof FullyQualifiedObjectType) {
            return null;
        }

        $file = $this->currentFileProvider->getFile();
        if (! $file instanceof File) {
            return null;
        }

        $importedName = $this->processFqnNameImport(
            $currentPhpParserNode,
            $identifierTypeNode,
            $staticType,
            $file
        );

        if ($importedName instanceof IdentifierTypeNode) {
            $spacelessPhpDocTagNode->name = '@' . $importedName->name;
            return $spacelessPhpDocTagNode;
        }

        return null;
    }
}
