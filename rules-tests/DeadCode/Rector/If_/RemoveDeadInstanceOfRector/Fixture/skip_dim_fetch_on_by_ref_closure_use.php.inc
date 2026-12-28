<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class SkipDimFetchOnByRefClosureUse
{
    /**
     * @param string[] $names
     */
    public function run(array $names, \DateTime $dateTime): array
    {
        $items = [];
        foreach ($names as $name) {
            $items[$name] = $dateTime;
        }

        return array_filter($names, function (string $name) use (&$items): bool {
            if (! $items[$name] instanceof \DateTime) {
                $items[$name] = new \DateTime($name);
            }

            return $items[$name]->getTimestamp() > 0;
        });
    }
}
