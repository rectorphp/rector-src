<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadIfBlockRector\Fixture;

final class KeepChangedVariableInCondition
{
    public function run($a, $b)
    {
        if ($a && ($x = $b)) {
        } else {
            echo 'else';
        }

        if ($a++) {
        } elseif ($b) {
            echo 'elseif';
        }

        return [$a, $x];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadIfBlockRector\Fixture;

final class KeepChangedVariableInCondition
{
    public function run($a, $b)
    {
        if (!($a && $x = $b)) {
            echo 'else';
        }

        if (!$a++ && $b) {
            echo 'elseif';
        }

        return [$a, $x];
    }
}

?>
