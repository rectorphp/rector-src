<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepConcatObject
{
    public function run(\Stringable $oid, string $name)
    {
        $oid . '';

        '' . $oid;

        $name . '';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepConcatObject
{
    public function run(\Stringable $oid, string $name)
    {
        $oid . '';

        '' . $oid;
    }
}

?>
