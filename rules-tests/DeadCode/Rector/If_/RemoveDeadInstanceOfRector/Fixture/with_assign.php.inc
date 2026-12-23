<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class WithAssign
{
    public function run(string $name)
    {
        if (($date = $this->create($name)) instanceof \DateTime) {
            echo $date->format('Y');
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

final class WithAssign
{
    public function run(string $name)
    {
        $date = $this->create($name);
        echo $date->format('Y');
    }

    private function create(string $name): \DateTime
    {
        return new \DateTime($name);
    }
}

?>
