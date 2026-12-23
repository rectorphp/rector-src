<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveDeadInstanceOfRector\Fixture;

final class NegatedWithAssign
{
    public function run(array $names)
    {
        foreach ($names as $name) {
            if (! ($date = $this->create($name)) instanceof \DateTime) {
                echo 'missing';

                continue;
            }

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

final class NegatedWithAssign
{
    public function run(array $names)
    {
        foreach ($names as $name) {
            $date = $this->create($name);

            echo $date->format('Y');
        }
    }

    private function create(string $name): \DateTime
    {
        return new \DateTime($name);
    }
}

?>
