<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class SkipDocblockNotNull
{
    public function run(array $items, \DateTime $dateTime)
    {
        return $items[$this->getName($dateTime)];
    }

    /**
     * @return ($value is \DateTime ? string : string|null)
     */
    private function getName(object $value): ?string
    {
        return $value instanceof \DateTime ? 'name' : null;
    }
}
