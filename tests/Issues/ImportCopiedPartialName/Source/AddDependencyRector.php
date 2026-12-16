<?php

declare(strict_types=1);

namespace Rector\Tests\Issues\ImportCopiedPartialName\Source;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Type\ObjectType;
use Rector\NodeManipulator\ClassDependencyManipulator;
use Rector\PostRector\ValueObject\PropertyMetadata;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

final class AddDependencyRector extends AbstractRector
{
    public function __construct(
        private readonly ClassDependencyManipulator $classDependencyManipulator
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Add constructor dependency', []);
    }

    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    public function refactor(Node $node): ?Node
    {
        if ($node->getMethod('__construct') !== null) {
            return null;
        }

        $this->classDependencyManipulator->addConstructorDependency(
            $node,
            new PropertyMetadata('nodeFinder', new ObjectType('PhpParser\NodeFinder'))
        );

        return $node;
    }
}
