<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class PropertyValue
{
    private string $defaultName = 'unknown';

    public function run(?string $nick): string
    {
        $value = $this->defaultName;
        if ($nick !== null) {
            $value = $nick;
        }

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class PropertyValue
{
    private string $defaultName = 'unknown';

    public function run(?string $nick): string
    {
        if ($nick !== null) {
            return $nick;
        }

        return $this->defaultName;
    }
}

?>
