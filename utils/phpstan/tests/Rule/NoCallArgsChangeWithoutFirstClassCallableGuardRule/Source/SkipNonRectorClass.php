<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule\Source;

use PhpParser\Node\Expr\FuncCall;

final class SkipNonRectorClass
{
    public function run(FuncCall $funcCall): void
    {
        unset($funcCall->args[0]);
    }
}
