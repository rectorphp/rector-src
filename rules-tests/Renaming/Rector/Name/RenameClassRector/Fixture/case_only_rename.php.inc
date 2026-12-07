<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class CaseOnlyRename
{
    public function run($platform): bool
    {
        return $platform instanceof \Doctrine\DBAL\Platforms\SqlitePlatform;
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\Name\RenameClassRector\Fixture;

final class CaseOnlyRename
{
    public function run($platform): bool
    {
        return $platform instanceof \Doctrine\DBAL\Platforms\SQLitePlatform;
    }
}

?>
