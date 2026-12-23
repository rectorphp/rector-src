<?php

namespace Rector\Tests\DeadCode\Rector\For_\RemoveDeadLoopRector\Fixture;

final class SkipLoopVariableUsedAfterBlock
{
    public function afterIf(string $text, bool $trim)
    {
        $i = 0;
        if ($trim) {
            for (; isset($text[$i]) && $text[$i] === ' '; ++$i) {
            }
        }

        return substr($text, $i);
    }

    public function nextIteration(\DOMNode $node)
    {
        $next = $node;
        while (! $next instanceof \DOMElement) {
            if ($node instanceof \DOMNode) {
                echo $next?->nodeName;

                for ($next = $node->previousSibling; $next instanceof \DOMText; $next = $next->previousSibling) {
                }
            }

            $node = $node->parentNode;
        }
    }
}
