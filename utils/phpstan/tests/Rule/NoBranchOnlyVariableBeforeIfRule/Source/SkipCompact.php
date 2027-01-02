<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class SkipCompact
{
    /**
     * @return array<string, string>
     */
    public function run(object $object, bool $isSpecial): array
    {
        $name = $object::class;

        if ($isSpecial) {
            return compact('name');
        }

        return [];
    }
}
