<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

class KeepDefaultLast
{
    public function run($part, array $parts)
    {
        switch ($part) {
            case 'max':
                $newPart = 'max';

                break;
            case 'total':
                $newPart = $parts[3];

                break;
            default:
                $newPart = 'max';

                break;
        }

        return $newPart;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Switch_\RemoveDuplicatedCaseInSwitchRector\Fixture;

class KeepDefaultLast
{
    public function run($part, array $parts)
    {
        switch ($part) {
            case 'total':
                $newPart = $parts[3];

                break;
            case 'max':
            default:
                $newPart = 'max';

                break;
        }

        return $newPart;
    }
}

?>
