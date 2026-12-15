<?php

declare(strict_types=1);

namespace Rector\DeadCode\Rector\Node;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Stmt\ClassConst;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Property;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTextNode;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfo;
use Rector\BetterPhpDocParser\PhpDocInfo\PhpDocInfoFactory;
use Rector\Comments\NodeDocBlock\DocBlockUpdater;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Rector\Tests\DeadCode\Rector\Node\RemoveDocblockSummaryDuplicatingNameRector\RemoveDocblockSummaryDuplicatingNameRectorTest
 */
final class RemoveDocblockSummaryDuplicatingNameRector extends AbstractRector
{
    /**
     * Words ignored on both sides, so "Get the user." matches getUser()
     *
     * @var string[]
     */
    private const array FILLER_WORDS = ['a', 'an', 'the'];

    public function __construct(
        private readonly PhpDocInfoFactory $phpDocInfoFactory,
        private readonly DocBlockUpdater $docBlockUpdater,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Remove docblock summary that only repeats the name of the method, function, property or constant',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class SomeClass
{
    /**
     * The user name.
     */
    private string $userName;

    /**
     * Get the user name.
     *
     * @return non-empty-string
     */
    public function getUserName(): string
    {
        return $this->userName;
    }
}
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
class SomeClass
{
    private string $userName;

    /**
     * @return non-empty-string
     */
    public function getUserName(): string
    {
        return $this->userName;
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
        return [ClassMethod::class, Function_::class, Property::class, ClassConst::class];
    }

    /**
     * @param ClassMethod|Function_|Property|ClassConst $node
     */
    public function refactor(Node $node): ?Node
    {
        if (! $node->getDocComment() instanceof Doc) {
            return null;
        }

        $name = $this->resolveName($node);
        if ($name === null) {
            return null;
        }

        $nameWords = $this->splitNameToWords($name);
        if ($nameWords === []) {
            return null;
        }

        $phpDocInfo = $this->phpDocInfoFactory->createFromNode($node);
        if (! $phpDocInfo instanceof PhpDocInfo) {
            return null;
        }

        $phpDocNode = $phpDocInfo->getPhpDocNode();
        $firstChildNode = $phpDocNode->children[0] ?? null;
        if (! $firstChildNode instanceof PhpDocTextNode) {
            return null;
        }

        $summary = trim($firstChildNode->text);

        // only a single-line summary; anything longer says more than the name
        if ($summary === '' || str_contains($summary, "\n")) {
            return null;
        }

        if ($this->splitSummaryToWords($summary) !== $nameWords) {
            return null;
        }

        array_shift($phpDocNode->children);

        // drop the empty line that separated the summary from the tags
        while ($phpDocNode->children !== []) {
            $nextChildNode = $phpDocNode->children[0];
            if ($nextChildNode instanceof PhpDocTextNode && trim($nextChildNode->text) === '') {
                array_shift($phpDocNode->children);
                continue;
            }

            break;
        }

        $this->docBlockUpdater->updateRefactoredNodeWithPhpDocInfo($node);

        return $node;
    }

    private function resolveName(ClassMethod|Function_|Property|ClassConst $node): ?string
    {
        if ($node instanceof Property) {
            // a shared docblock on "public $a, $b;" describes more than one name
            if (count($node->props) !== 1) {
                return null;
            }

            return $node->props[0]->name->toString();
        }

        if ($node instanceof ClassConst) {
            if (count($node->consts) !== 1) {
                return null;
            }

            return $node->consts[0]->name->toString();
        }

        return $node->name->toString();
    }

    /**
     * @return string[]
     */
    private function splitNameToWords(string $name): array
    {
        // getHTTPClient => get HTTP Client, MAX_SIZE => MAX SIZE
        $spacedName = preg_replace('#(?<=[a-z0-9])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])#', ' ', $name);

        return $this->normalizeWords(str_replace('_', ' ', (string) $spacedName));
    }

    /**
     * @return string[]
     */
    private function splitSummaryToWords(string $summary): array
    {
        return $this->normalizeWords((string) preg_replace('#[^\p{L}\p{N}]+#u', ' ', $summary));
    }

    /**
     * @return string[]
     */
    private function normalizeWords(string $text): array
    {
        $words = preg_split('#\s+#', strtolower(trim($text)), -1, PREG_SPLIT_NO_EMPTY);
        if ($words === false) {
            return [];
        }

        return array_values(array_diff($words, self::FILLER_WORDS));
    }
}
