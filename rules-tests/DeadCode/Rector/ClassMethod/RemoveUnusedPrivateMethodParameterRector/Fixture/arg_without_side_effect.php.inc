<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class ArgWithoutSideEffect
{
    private int $position = 0;

    public function getter()
    {
        $this->printLine('line', $this->getPosition());
    }

    public function closure()
    {
        $this->printCallback('line', fn () => $this->position = 5);
    }

    public function newWithoutConstructor()
    {
        $this->printObject('line', new \stdClass());
    }

    private function getPosition(): int
    {
        return $this->position;
    }

    private function printLine(string $name, int $value)
    {
        echo $name;
    }

    private function printCallback(string $name, callable $callback)
    {
        echo $name;
    }

    private function printObject(string $name, object $object)
    {
        echo $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class ArgWithoutSideEffect
{
    private int $position = 0;

    public function getter()
    {
        $this->printLine('line');
    }

    public function closure()
    {
        $this->printCallback('line');
    }

    public function newWithoutConstructor()
    {
        $this->printObject('line');
    }

    private function getPosition(): int
    {
        return $this->position;
    }

    private function printLine(string $name)
    {
        echo $name;
    }

    private function printCallback(string $name)
    {
        echo $name;
    }

    private function printObject(string $name)
    {
        echo $name;
    }
}

?>
