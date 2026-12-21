<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\StrictInArrayRector\Fixture;

use Rector\Tests\CodingStyle\Rector\FuncCall\StrictInArrayRector\Source\SomeStatus;

final class EnumCases
{
    public function run(SomeStatus $status)
    {
        return in_array($status, [SomeStatus::Active, SomeStatus::Inactive]);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\StrictInArrayRector\Fixture;

use Rector\Tests\CodingStyle\Rector\FuncCall\StrictInArrayRector\Source\SomeStatus;

final class EnumCases
{
    public function run(SomeStatus $status)
    {
        return in_array($status, [SomeStatus::Active, SomeStatus::Inactive], true);
    }
}

?>
