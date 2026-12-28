<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class SkipStaticPropertyAssigned
{
    private static ?string $binary = null;

    public function getBinary(array $locations): string
    {
        if (self::$binary === null) {
            foreach ($locations as $location) {
                if (is_readable($location)) {
                    self::$binary = $location;
                    break;
                }
            }
        }

        if (self::$binary === null) {
            self::$binary = 'php';
        }

        return self::$binary;
    }
}
