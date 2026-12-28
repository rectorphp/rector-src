<?php

namespace Rector\Tests\Php84\Rector\Foreach_\ForeachToArrayAllRector\Fixture;

final class SkipByRefValue
{
    public function run(array $rows): bool
    {
        $isValid = true;
        foreach ($rows as &$row) {
            if (! $this->normalize($row)) {
                $isValid = false;
                break;
            }
        }

        return $isValid;
    }

    private function normalize(array &$row): bool
    {
        $row['name'] = trim($row['name']);

        return $row['name'] !== '';
    }
}
