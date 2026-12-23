<?php

namespace Rector\Tests\Issues\ScopeRefreshOfReplacedStmts\Fixture;

final class KeepNullableAssignedInLoop
{
    public function run(array $dates)
    {
        if ($dates === []) {
            return null;
        } else {
            $previousDate = null;
            foreach ($dates as $date) {
                if ($date instanceof \DateTime) {
                    if ($previousDate instanceof \DateTime) {
                        echo $previousDate->format('Y');
                    }

                    $previousDate = $date;
                }
            }

            return $previousDate;
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\ScopeRefreshOfReplacedStmts\Fixture;

final class KeepNullableAssignedInLoop
{
    public function run(array $dates)
    {
        if ($dates === []) {
            return null;
        }
        $previousDate = null;
        foreach ($dates as $date) {
            if ($date instanceof \DateTime) {
                if ($previousDate instanceof \DateTime) {
                    echo $previousDate->format('Y');
                }

                $previousDate = $date;
            }
        }
        return $previousDate;
    }
}

?>
