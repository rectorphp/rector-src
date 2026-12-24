<?php

namespace Rector\Tests\Issues\SkipImportPaths\Fixture;

use PhpParser\Node\Expr\Assign;

final class RemoveUnusedImport
{
    public function run(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\SkipImportPaths\Fixture;

final class RemoveUnusedImport
{
    public function run(): void
    {
    }
}

?>
