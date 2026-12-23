<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class SkipDynamicCaseMovedBeforeAnother
{
    public function run(object|string $connection)
    {
        switch (true) {
            case $connection instanceof \PDO:
                return 'pdo';
            case ! is_string($connection):
                return 'unknown';
            // a string only here, after the check above
            case str_starts_with($connection, 'mysql:'):
                return 'pdo';
        }

        return null;
    }
}
