<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipUsedInCondition
{
    public function run(object $object): string
    {
        $name = $object::class;

        if ($name === 'stdClass') {
            return 'special ' . $name;
        }

        return 'common';
    }

    public function inElseIf(object $object, bool $isSpecial): string
    {
        $name = $object::class;

        if ($isSpecial) {
            return 'special';
        } elseif ($name === 'stdClass') {
            return 'standard';
        }

        return 'common';
    }
}
