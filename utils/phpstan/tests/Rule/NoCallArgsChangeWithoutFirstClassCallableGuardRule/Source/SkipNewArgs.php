<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule\Source;

use PhpParser\Node\Expr\New_;
use Rector\Rector\AbstractRector;

final class SkipNewArgs extends AbstractRector
{
    public function refactor(New_ $new): void
    {
        unset($new->args[0]);
    }
}
