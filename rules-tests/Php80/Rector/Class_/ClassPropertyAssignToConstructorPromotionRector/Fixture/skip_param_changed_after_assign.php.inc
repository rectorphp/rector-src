<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class SkipParamChangedAfterAssign
{
    private string $slug;

    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;

        $name = strtolower($name);
        $this->slug = str_replace(' ', '-', $name);
    }
}

final class SkipParamChangedByRef
{
    private int $lowest;

    private array $prices;

    public function __construct(array $prices)
    {
        $this->prices = $prices;

        sort($prices);
        $this->lowest = $prices[0];
    }
}

final class SkipParamIncremented
{
    private int $next;

    private int $page;

    public function __construct(int $page)
    {
        $this->page = $page;

        ++$page;
        $this->next = $page;
    }
}

final class SkipParamChangedInLoop
{
    private array $names = [];

    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;

        while ($items !== []) {
            [$this->names[], $items['rest']] = ['name', null];
            unset($items['rest']);
        }
    }
}

final class SkipParamChangedByNamedRefArg
{
    private array $matches;

    public function __construct(array $matches, string $subject)
    {
        $this->matches = $matches;

        preg_match(matches: $matches, pattern: '#a#', subject: $subject);
    }
}

final class SkipParamChangedByVariadicRefArg
{
    private string $city;

    public function __construct(string $city, string $address)
    {
        $this->city = $city;

        sscanf($address, '%d %s %s', $number, $street, $city);
    }
}
