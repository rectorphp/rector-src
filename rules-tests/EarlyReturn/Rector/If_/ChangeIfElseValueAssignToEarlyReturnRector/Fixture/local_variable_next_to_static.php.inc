<?php

namespace Rector\Tests\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector\Fixture;

final class LocalVariableNextToStatic
{
    public function run(string $key)
    {
        static $cache = [];
        global $config;

        if (isset($cache[$key])) {
            $value = $cache[$key];
        } else {
            $value = $config[$key] ?? null;
        }

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\EarlyReturn\Rector\If_\ChangeIfElseValueAssignToEarlyReturnRector\Fixture;

final class LocalVariableNextToStatic
{
    public function run(string $key)
    {
        static $cache = [];
        global $config;

        if (isset($cache[$key])) {
            return $cache[$key];
        }

        return $config[$key] ?? null;
    }
}

?>
