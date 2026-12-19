<?php

declare(strict_types=1);

namespace Rector\DeadCode\Rector\Array_;

use PhpParser\Node;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\PreDec;
use PhpParser\Node\Expr\PreInc;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Scalar;
use PhpParser\Node\Scalar\InterpolatedString;
use Rector\DeadCode\SideEffect\SideEffectNodeDetector;
use Rector\NodeAnalyzer\ExprAnalyzer;
use Rector\PhpParser\Printer\BetterStandardPrinter;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

/**
 * @see \Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\RemoveDuplicatedArrayKeyRectorTest
 */
final class RemoveDuplicatedArrayKeyRector extends AbstractRector
{
    public function __construct(
        private readonly BetterStandardPrinter $betterStandardPrinter,
        private readonly ExprAnalyzer $exprAnalyzer,
        private readonly SideEffectNodeDetector $sideEffectNodeDetector
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Remove duplicated key in defined arrays', [
            new CodeSample(
                <<<'CODE_SAMPLE'
$item = [
    1 => 'A',
    1 => 'B'
];
CODE_SAMPLE
                ,
                <<<'CODE_SAMPLE'
$item = [
    1 => 'B'
];
CODE_SAMPLE
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [Array_::class];
    }

    /**
     * @param Array_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $duplicatedArrayItemsGroups = $this->resolveDuplicatedArrayItemsGroups($node);
        if ($duplicatedArrayItemsGroups === []) {
            return null;
        }

        $hasChanged = false;

        foreach ($duplicatedArrayItemsGroups as $duplicatedArrayItems) {
            $keys = array_keys($duplicatedArrayItems);

            // an item between them may set the same key, so the last value would not win anymore once moved
            if ($this->hasOverridableItemBetween($node, $keys[0], $keys[count($keys) - 1])) {
                continue;
            }

            // the last value wins, but the key stays at its first position
            $node->items[$keys[0]] = $duplicatedArrayItems[$keys[count($keys) - 1]];

            foreach (array_slice($keys, 1) as $key) {
                unset($node->items[$key]);
            }

            $hasChanged = true;
        }

        if (! $hasChanged) {
            return null;
        }

        return $node;
    }

    private function hasOverridableItemBetween(Array_ $array, int $firstPosition, int $lastPosition): bool
    {
        for ($position = $firstPosition + 1; $position < $lastPosition; ++$position) {
            $arrayItem = $array->items[$position] ?? null;
            if (! $arrayItem instanceof ArrayItem) {
                continue;
            }

            if ($arrayItem->unpack) {
                return true;
            }

            if ($arrayItem->key instanceof Expr && (! $arrayItem->key instanceof Scalar || $arrayItem->key instanceof InterpolatedString)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<array<int, ArrayItem>> items with the same key, by their position in the array
     */
    private function resolveDuplicatedArrayItemsGroups(Array_ $array): array
    {
        $arrayItemsByKeys = [];

        foreach ($array->items as $position => $arrayItem) {
            if (! $arrayItem instanceof ArrayItem) {
                continue;
            }

            if (! $arrayItem->key instanceof Expr) {
                continue;
            }

            // local variable is mostly fine, other dynamic, just skip
            if (! $arrayItem->key instanceof Variable && $this->exprAnalyzer->isDynamicExpr($arrayItem->key)) {
                continue;
            }

            $keyValue = $this->betterStandardPrinter->print($arrayItem->key);
            $arrayItemsByKeys[$keyValue][$position] = $arrayItem;
        }

        return $this->filterItemsWithSameKey($arrayItemsByKeys);
    }

    /**
     * @param array<string, array<int, ArrayItem>> $arrayItemsByKeys
     * @return array<array<int, ArrayItem>>
     */
    private function filterItemsWithSameKey(array $arrayItemsByKeys): array
    {
        return array_filter($arrayItemsByKeys, function (array $arrayItems): bool {
            if (count($arrayItems) <= 1) {
                return false;
            }

            $firstKey = current($arrayItems)
                ->key;
            if ($firstKey instanceof PreInc || $firstKey instanceof PreDec) {
                return false;
            }

            // removed or moved value would not be evaluated as before
            return array_all(
                $arrayItems,
                fn (ArrayItem $arrayItem): bool => ! $this->sideEffectNodeDetector->detect($arrayItem->value)
            );
        });
    }
}
