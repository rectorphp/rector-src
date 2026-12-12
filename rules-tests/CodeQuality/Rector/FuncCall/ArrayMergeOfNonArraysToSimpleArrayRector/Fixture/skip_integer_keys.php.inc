<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayMergeOfNonArraysToSimpleArrayRector\Fixture;

final class SkipIntegerKeys
{
    private const int DRAFT = 1;

    private const int PAID = 2;

    public function literal()
    {
        return array_merge([1 => 'first'], [1 => 'second']);
    }

    public function constant()
    {
        return array_merge([self::DRAFT => 'Draft', self::PAID => 'Paid'], [self::PAID => 'Paid online']);
    }

    public function numericString()
    {
        return array_merge(['5' => 'first'], ['5' => 'second']);
    }

    public function single()
    {
        return array_merge([5 => 'first', 'second']);
    }

    public function possiblyNumeric(string $first, int $second)
    {
        return array_merge([$first => 'first'], [$second => 'second']);
    }
}
