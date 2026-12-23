<?php

declare(strict_types=1);

namespace Rector\Tests\PhpDocParser\PhpDocParser\PhpDocNodeVisitor;

use PHPStan\PhpDocParser\Ast\NodeTraverser;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTagNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTextNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\ReturnTagValueNode;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use Rector\PhpDocParser\PhpDocParser\PhpDocNodeVisitor\ParentConnectingPhpDocNodeVisitor;
use Rector\PhpDocParser\PhpDocParser\ValueObject\PhpDocAttributeKey;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use WeakReference;

final class ParentConnectingPhpDocNodeVisitorTest extends AbstractLazyTestCase
{
    private NodeTraverser $phpDocNodeTraverser;

    protected function setUp(): void
    {
        parent::setUp();

        $parentConnectingPhpDocNodeVisitor = $this->make(ParentConnectingPhpDocNodeVisitor::class);
        $this->phpDocNodeTraverser = new NodeTraverser([$parentConnectingPhpDocNodeVisitor]);
    }

    public function testTypeNode(): void
    {
        $phpDocNode = $this->createPhpDocNode();
        $this->phpDocNodeTraverser->traverse([$phpDocNode]);

        /** @var PhpDocTagNode $phpDocChildNode */
        $phpDocChildNode = $phpDocNode->children[0];

        $returnTagValueNode = $phpDocChildNode->value;

        $this->assertInstanceOf(ReturnTagValueNode::class, $returnTagValueNode);

        /** @var ReturnTagValueNode $returnTagValueNode */
        $returnParent = $returnTagValueNode->getAttribute(PhpDocAttributeKey::PARENT);
        $this->assertInstanceOf(WeakReference::class, $returnParent);
        $this->assertSame($phpDocChildNode, $returnParent->get());

        $returnTypeParent = $returnTagValueNode->type->getAttribute(PhpDocAttributeKey::PARENT);
        $this->assertInstanceOf(WeakReference::class, $returnTypeParent);
        $this->assertSame($returnTagValueNode, $returnTypeParent->get());

        // test child + parent node
        $phpDocChildNode = $phpDocNode->children[0];
        $this->assertInstanceOf(PhpDocTagNode::class, $phpDocChildNode);

        $childParent = $phpDocChildNode->getAttribute(PhpDocAttributeKey::PARENT);
        $this->assertInstanceOf(WeakReference::class, $childParent);
        $this->assertSame($phpDocNode, $childParent->get());
    }

    public function testChildDoesNotKeepParentAlive(): void
    {
        $phpDocNode = $this->createPhpDocNode();
        $this->phpDocNodeTraverser->traverse([$phpDocNode]);

        $child = $phpDocNode->children[0];
        $parentReference = $child->getAttribute(PhpDocAttributeKey::PARENT);
        $this->assertInstanceOf(WeakReference::class, $parentReference);
        $this->assertSame($phpDocNode, $parentReference->get());

        unset($phpDocNode);

        $this->assertNull($parentReference->get());
    }

    private function createPhpDocNode(): PhpDocNode
    {
        $returnTagValueNode = new ReturnTagValueNode(new IdentifierTypeNode('string'), '');

        return new PhpDocNode([
            new PhpDocTagNode('@return', $returnTagValueNode),
            new PhpDocTextNode('some text'),
        ]);
    }
}
