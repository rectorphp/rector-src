<?php

declare(strict_types=1);

namespace Rector\Utils\PHPStan\Tests\Rule\NoBranchOnlyVariableBeforeIfRule\Source;

final class BranchOnlyVariable
{
    public function directBranch(object $object, bool $isSpecial): string
    {
        $name = $object::class;

        if ($isSpecial) {
            return 'special ' . $name;
        }

        return 'common';
    }

    public function afterOtherStmts(string $value, int $limit): string
    {
        $length = strlen($value);
        $half = (int) ($limit / 2);

        if ($half > 10) {
            return 'long';
        } elseif ($half > 5) {
            return str_repeat('-', $length);
        }

        return 'short';
    }

    /**
     * @param string[] $items
     */
    public function insideLoop(array $items): int
    {
        $count = 0;
        foreach ($items as $key => $item) {
            $nextItem = $items[$key + 1] ?? null;

            if ($item === 'a') {
                $count += $nextItem === 'b' ? 1 : 0;
            }
        }

        return $count;
    }

    public function insideClosure(): callable
    {
        return static function (string $value, bool $isPrefixed): string {
            $prefix = strtoupper($value);

            if ($isPrefixed) {
                return static fn (string $suffix): string => $prefix . $suffix;
            }

            return $value;
        };
    }
}
