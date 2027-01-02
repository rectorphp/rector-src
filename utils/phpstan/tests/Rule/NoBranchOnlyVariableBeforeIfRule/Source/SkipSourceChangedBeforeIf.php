<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipSourceChangedBeforeIf
{
    public function run(\stdClass $object, bool $isSpecial): string
    {
        $oldName = $object->name;
        $object->name = 'changed';

        if ($isSpecial) {
            return 'special ' . $oldName;
        }

        return 'common';
    }

    public function counter(int $position, bool $isSpecial): int
    {
        $oldPosition = $position;
        $position += 5;

        if ($isSpecial) {
            return $oldPosition;
        }

        return $position;
    }
}
