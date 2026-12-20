<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

final class UnrelatedCallInAssign
{
    private ?string $year = null;

    public function __construct(\DateTimeImmutable $dateTime)
    {
        $this->year = $dateTime->format('Y');
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveDefaultValueFromAssignedPropertyRector\Fixture;

final class UnrelatedCallInAssign
{
    private ?string $year;

    public function __construct(\DateTimeImmutable $dateTime)
    {
        $this->year = $dateTime->format('Y');
    }
}

?>
