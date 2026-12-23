<?php

namespace Rector\Tests\CodeQuality\NodeAnalyzer\UnsetPropertyNamesResolver\Source\Nested;

final class UnsetSigner
{
    public function run(object $node): void
    {
        unset($node->signer);
    }
}
