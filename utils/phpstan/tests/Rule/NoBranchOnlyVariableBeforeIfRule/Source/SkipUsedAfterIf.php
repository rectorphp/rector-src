<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipUsedAfterIf
{
    public function run(object $object, bool $isSpecial): string
    {
        $name = $object::class;

        if ($isSpecial) {
            return 'special ' . $name;
        }

        return $name;
    }

    public function reassignedInBranch(bool $isSpecial): string
    {
        if ($isSpecial) {
            $name = 'special';

            if (PHP_VERSION_ID > 80000) {
                $name .= ' modern';
            }
        } else {
            $name = 'common';
        }

        return $name;
    }
}
