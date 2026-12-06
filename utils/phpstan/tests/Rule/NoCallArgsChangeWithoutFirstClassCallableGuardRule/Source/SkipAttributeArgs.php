<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoCallArgsChangeWithoutFirstClassCallableGuardRule\Source;

use PhpParser\Node\Attribute;
use Rector\Rector\AbstractRector;

final class SkipAttributeArgs extends AbstractRector
{
    public function refactor(Attribute $attribute): void
    {
        $attribute->args = [];
    }
}
