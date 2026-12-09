<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipPropertyKeptBetween
{
    private string $name;

    private array $cache = [];

    private int $limit;

    public function __construct(string $name, int $limit)
    {
        $this->name = $name;
        $this->limit = $limit;
    }
}
