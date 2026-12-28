<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayFindRector\Fixture;

final class SkipByRefValue
{
    public function run(array $rows): ?array
    {
        $found = null;
        foreach ($rows as &$row) {
            if ($this->normalize($row)) {
                $found = $row;
                break;
            }
        }

        return $found;
    }

    private function normalize(array &$row): bool
    {
        $row['name'] = trim($row['name']);

        return $row['name'] !== '';
    }
}
