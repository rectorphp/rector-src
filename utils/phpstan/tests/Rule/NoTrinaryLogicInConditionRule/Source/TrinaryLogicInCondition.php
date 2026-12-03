<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoTrinaryLogicInConditionRule\Source;

use PHPStan\Type\Type;

final class TrinaryLogicInCondition
{
    public function run(Type $type, bool $flag): bool
    {
        if ($type->isInteger()) {
        }

        if (! $type->isString()) {
        }

        if ($flag && $type->isNull()) {
        }

        return $type->isFloat()
            ? true
            : $flag || $type->isArray();
    }
}
