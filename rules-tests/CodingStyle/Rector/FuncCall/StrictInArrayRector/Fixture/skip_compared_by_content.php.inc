<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\StrictInArrayRector\Fixture;

final class SkipComparedByContent
{
    public function objects(\DateTimeImmutable $date)
    {
        $dates = [new \DateTimeImmutable('2026-01-01')];

        // == compares objects by their properties, === by identity
        return in_array($date, $dates);
    }

    public function arrays(array $row)
    {
        $rows = [['id' => 1, 'name' => 'a']];

        // == ignores the order of the keys
        return in_array($row, $rows);
    }

    public function numericStrings(string $code)
    {
        $codes = ['10', '20'];

        // == compares numeric strings as numbers, so '1e1' is found
        return in_array($code, $codes);
    }
}
