<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SkipCoalesceOfDocblockArrayShape
{
    /**
     * @return array{subject: string, htmlbody: string}|null
     */
    public static function find(string $id): ?array
    {
        return null;
    }

    public function run(string $id): string
    {
        return (string) (self::find($id)['htmlbody'] ?? '');
    }
}
