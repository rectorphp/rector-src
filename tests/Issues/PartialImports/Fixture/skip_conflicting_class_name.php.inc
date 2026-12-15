<?php

namespace Rector\Tests\Issues\PartialImports\Fixture;

use PhpParser\Node\Expr\Assign;

final class Node
{
    public function run(Assign $assign): void
    {
    }
}
