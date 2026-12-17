<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class FunctionLikeInAssignedValue
{
    public function closure(int $i)
    {
        $value = function () use ($i) {
            $i++;
        };
        $value = 5;

        return $value;
    }

    public function arrowFunction(int $i)
    {
        $value = fn () => $i++;
        $value = 5;

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class FunctionLikeInAssignedValue
{
    public function closure(int $i)
    {
        $value = 5;

        return $value;
    }

    public function arrowFunction(int $i)
    {
        $value = 5;

        return $value;
    }
}

?>
