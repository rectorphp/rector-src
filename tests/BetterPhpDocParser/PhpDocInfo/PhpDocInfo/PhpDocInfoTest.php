<?php

declare(strict_types=1);

namespace Rector\Tests\BetterPhpDocParser\PhpDocInfo\PhpDocInfo;

use Nette\Utils\FileSystem;
use PhpParser\Comment\Doc;
use PhpParser\Node\Stmt\Nop;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTextNode;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfo;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\BetterPhpDocParser\Printer\PhpDocInfoPrinter;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\NodeTypeResolver\Reflection\BetterReflection\SourceLocatorProvider\DynamicSourceLocatorProvider;
use Rector\StaticTypeMapper\ValueObject\Type\NonExistingObjectType;
use Rector\Testing\PHPUnit\AbstractLazyTestCase;
use WeakReference;

final class PhpDocInfoTest extends AbstractLazyTestCase
{
    private PhpDocInfo $phpDocInfo;

    /**
     * The PhpDocInfo holds its node only as a weak reference, so keep it
     */
    private Nop $nop;

    private PhpDocInfoPrinter $phpDocInfoPrinter;

    protected function setUp(): void
    {
        parent::setUp();

        // to avoid reflection parsing previous files
        $dynamicSourceLocatorProvider = $this->make(DynamicSourceLocatorProvider::class);
        $dynamicSourceLocatorProvider->reset();

        $this->phpDocInfoPrinter = $this->make(PhpDocInfoPrinter::class);

        $phpDocInfo = $this->createPhpDocInfoFromFile(__DIR__ . '/Source/doc.txt');
        $this->assertInstanceOf(PhpDocInfo::class, $phpDocInfo);

        $this->phpDocInfo = $phpDocInfo;
    }

    public function testGetTagsByName(): void
    {
        $paramTags = $this->phpDocInfo->getTagsByName('param');
        $this->assertCount(2, $paramTags);
    }

    public function testGetVarType(): void
    {
        $nonExistingObjectType = new NonExistingObjectType('SomeType');
        $this->assertEquals($nonExistingObjectType, $this->phpDocInfo->getVarType());
    }

    public function testGetReturnType(): void
    {
        $nonExistingObjectType = new NonExistingObjectType('SomeType');
        $this->assertEquals($nonExistingObjectType, $this->phpDocInfo->getReturnType());
    }

    public function testDoNotAddSpaseWhenAddEmptyString(): void
    {
        $this->phpDocInfo->addPhpDocTagNode(new PhpDocTextNode(''));
        $this->phpDocInfo->addPhpDocTagNode(new PhpDocTextNode('Some text'));

        $printedPhpDocInfo = $this->phpDocInfoPrinter->printFormatPreserving($this->phpDocInfo);
        $printedPhpDocInfo = str_replace("\r\n", "\n", $printedPhpDocInfo);

        $fileContent = str_replace(
            "\r\n",
            "\n",
            FileSystem::read(__DIR__ . '/Source/expected-without-space-when-add-empty-string.txt')
        );

        $this->assertSame($fileContent, $printedPhpDocInfo);
    }

    public function testNodeIsFreedWithoutGarbageCollector(): void
    {
        $phpDocInfoFactory = $this->make(PhpDocInfoFactory::class);

        $nop = new Nop();
        $nop->setDocComment(new Doc('/** @var SomeType $value */'));

        $phpDocInfo = $phpDocInfoFactory->createFromNode($nop);
        $this->assertInstanceOf(PhpDocInfo::class, $phpDocInfo);
        $this->assertSame($phpDocInfo, $phpDocInfoFactory->createFromNode($nop));

        $nodeReference = WeakReference::create($nop);
        $phpDocInfoReference = WeakReference::create($phpDocInfo);

        // no cycle between the node and its PhpDocInfo, as bin/rector.php disables the garbage collector
        unset($nop, $phpDocInfo);

        $this->assertNull($nodeReference->get());
        $this->assertNull($phpDocInfoReference->get());
    }

    public function testMovedToAnotherNodeAfterOriginalNodeIsFreed(): void
    {
        $phpDocInfoFactory = $this->make(PhpDocInfoFactory::class);

        $nop = new Nop();
        $nop->setDocComment(new Doc('/** @var SomeType $value */'));

        $phpDocInfo = $phpDocInfoFactory->createFromNode($nop);
        $this->assertInstanceOf(PhpDocInfo::class, $phpDocInfo);

        // same as on node replacement, see CommentsMerger::mirrorComments()
        $newNop = new Nop();
        $newNop->setAttribute(AttributeKey::PHP_DOC_INFO, $phpDocInfo);
        unset($nop);

        $phpDocInfo = $phpDocInfoFactory->createFromNodeOrEmpty($newNop);

        $this->assertSame($newNop, $phpDocInfo->getNode());
        $this->assertEquals(new NonExistingObjectType('SomeType'), $phpDocInfo->getVarType());
    }

    public function testReusedObjectIdOfFreedNode(): void
    {
        $phpDocInfoFactory = $this->make(PhpDocInfoFactory::class);

        $nop = new Nop();
        $nop->setDocComment(new Doc('/** @var SomeType $value */'));

        $phpDocInfo = $phpDocInfoFactory->createFromNode($nop);
        $this->assertInstanceOf(PhpDocInfo::class, $phpDocInfo);

        // the PhpDocInfo stays alive, while its node is freed
        $objectId = spl_object_id($nop);
        unset($nop);

        $reusedIdNop = new Nop();
        $this->assertSame($objectId, spl_object_id($reusedIdNop));

        $this->assertNull($phpDocInfoFactory->createFromNode($reusedIdNop));
        $this->assertInstanceOf(PhpDocInfo::class, $phpDocInfo);
    }

    private function createPhpDocInfoFromFile(string $path): ?PhpDocInfo
    {
        $phpDocInfoFactory = $this->make(PhpDocInfoFactory::class);
        $phpDocContent = FileSystem::read($path);

        $this->nop = new Nop();
        $this->nop->setDocComment(new Doc($phpDocContent));

        return $phpDocInfoFactory->createFromNode($this->nop);
    }
}
