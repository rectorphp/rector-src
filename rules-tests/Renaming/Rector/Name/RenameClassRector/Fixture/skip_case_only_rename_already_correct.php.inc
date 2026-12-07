<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

use Doctrine\DBAL\Platforms\SQLitePlatform;

final class SkipCaseOnlyRenameAlreadyCorrect
{
    /**
     * @param SQLitePlatform $platform
     */
    public function run($platform): bool
    {
        return $platform instanceof SQLitePlatform;
    }
}
