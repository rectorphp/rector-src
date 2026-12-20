<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepInterpolatedObject
{
    public function run(\Stringable $oid, string $name)
    {
        // __toString() decodes the value
        "$oid";

        "$name";
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

final class KeepInterpolatedObject
{
    public function run(\Stringable $oid, string $name)
    {
        // __toString() decodes the value
        "$oid";
    }
}

?>
