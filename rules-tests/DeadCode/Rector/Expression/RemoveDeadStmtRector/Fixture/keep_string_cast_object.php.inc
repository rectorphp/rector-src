<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepStringCastObject
{
    public function run(\Stringable $oid, int $number)
    {
        (string) $oid;

        (string) $number;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepStringCastObject
{
    public function run(\Stringable $oid, int $number)
    {
        (string) $oid;
    }
}

?>
