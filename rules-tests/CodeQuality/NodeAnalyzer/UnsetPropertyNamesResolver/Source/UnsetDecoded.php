<?php

namespace Rector\Tests\CodeQuality\NodeAnalyzer\UnsetPropertyNamesResolver\Source;

final class UnsetDecoded
{
    public function run(array $list, int $i, object $node, string $name): void
    {
        unset($list[$i]->decoded);
        unset($node->$name, $node->items['key'], $list[$i]);
    }
}
