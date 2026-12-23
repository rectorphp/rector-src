<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class IncludeAndWithAssign
{
    public function run(string $name)
    {
        if (($date = $this->create($name)) instanceof \DateTime && $date->format('Y') === '2020') {
            echo $date->format('m');
        }
    }

    private function create(string $name): \DateTime
    {
        return new \DateTime($name);
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class IncludeAndWithAssign
{
    public function run(string $name)
    {
        $date = $this->create($name);
        if ($date->format('Y') === '2020') {
            echo $date->format('m');
        }
    }

    private function create(string $name): \DateTime
    {
        return new \DateTime($name);
    }
}

?>
