<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipUsedInTwoBranches
{
    public function run(object $object, bool $isSpecial): string
    {
        $name = $object::class;

        if ($isSpecial) {
            return 'special ' . $name;
        } else {
            return 'common ' . $name;
        }
    }
}
