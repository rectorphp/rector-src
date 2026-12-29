<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

final class VariableValueWithCallInCond
{
    public function run(string $param)
    {
        $value = $param;
        if ($this->isEnabled()) {
            $value = 'on';
        }

        return $value;
    }

    private function isEnabled(): bool
    {
        return true;
    }
}

?>
-----
<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

final class VariableValueWithCallInCond
{
    public function run(string $param)
    {
        if ($this->isEnabled()) {
            return 'on';
        }

        return $param;
    }

    private function isEnabled(): bool
    {
        return true;
    }
}

?>
