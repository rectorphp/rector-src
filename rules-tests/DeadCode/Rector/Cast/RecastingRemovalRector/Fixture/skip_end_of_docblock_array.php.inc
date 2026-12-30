<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SkipEndOfDocblockArray
{
    /**
     * @return string[]
     */
    private static function files(array $files): array
    {
        return $files;
    }

    public static function latest(array $files): string
    {
        $sorted = self::files($files);

        return $sorted !== [] ? basename((string) end($sorted)) : '';
    }
}
