<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoTrinaryLogicInConditionRule\Source;

use PHPStan\Type\Type;

final class SkipExtractedBool
{
    public function run(Type $type, bool $flag): bool
    {
        if ($type->isInteger()->yes()) {
        }

        if (! $type->isString()->no()) {
        }

        return $flag && $type->isNull()->maybe();
    }
}
