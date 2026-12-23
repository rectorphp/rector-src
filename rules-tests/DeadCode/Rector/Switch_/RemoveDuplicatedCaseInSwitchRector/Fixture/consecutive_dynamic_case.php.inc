<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class ConsecutiveDynamicCase
{
    public function run(string $dsn)
    {
        switch (true) {
            case str_starts_with($dsn, 'mysql:'):
                return 'pdo';
            case str_starts_with($dsn, 'pgsql:'):
                return 'pdo';
            case str_starts_with($dsn, 'redis:'):
                return 'redis';
        }

        return null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class ConsecutiveDynamicCase
{
    public function run(string $dsn)
    {
        switch (true) {
            case str_starts_with($dsn, 'mysql:'):
            case str_starts_with($dsn, 'pgsql:'):
                return 'pdo';
            case str_starts_with($dsn, 'redis:'):
                return 'redis';
        }

        return null;
    }
}

?>
