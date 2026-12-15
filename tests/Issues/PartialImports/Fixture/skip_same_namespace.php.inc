<?php

namespace PhpParser\Node\Expr;

final class SkipSameNamespace
{
    /**
     * @return Assign[]
     */
    public function run(Assign $assign): array
    {
        return [$assign];
    }
}
