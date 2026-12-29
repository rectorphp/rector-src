<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SkipResetOfFilteredDocblockArray
{
    /**
     * @return array<string, string|null>
     */
    private static function rules(): array
    {
        return [];
    }

    public function run(): string
    {
        $refused = array_filter(self::rules());

        return $refused ? (string) reset($refused) : '';
    }
}
