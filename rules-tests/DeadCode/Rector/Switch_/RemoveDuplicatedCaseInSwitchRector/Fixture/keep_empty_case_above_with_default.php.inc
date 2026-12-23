<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class KeepEmptyCaseAboveWithDefault
{
    public function run(int $severity): string
    {
        switch ($severity) {
            case E_ERROR:
                return 'fatal';
            case E_RECOVERABLE_ERROR:
            case E_USER_ERROR:
                return 'error';
            case E_NOTICE:
            case E_USER_NOTICE:
                return 'info';
            default:
                return 'error';
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

final class KeepEmptyCaseAboveWithDefault
{
    public function run(int $severity): string
    {
        switch ($severity) {
            case E_ERROR:
                return 'fatal';
            case E_NOTICE:
            case E_USER_NOTICE:
                return 'info';
            case E_RECOVERABLE_ERROR:
            case E_USER_ERROR:
            default:
                return 'error';
        }
    }
}

?>
