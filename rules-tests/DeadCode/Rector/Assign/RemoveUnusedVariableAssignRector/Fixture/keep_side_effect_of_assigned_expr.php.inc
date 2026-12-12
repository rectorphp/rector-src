<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class KeepSideEffectOfAssignedExpr
{
    private int $counter = 0;

    private ?string $current = null;

    public function multipleAssign(array $items)
    {
        $total = $count = 0;
        foreach ($items as $item) {
            $count += $item;
        }

        return $count;
    }

    public function propertyAssign(string $name)
    {
        $previous = $this->current = $name;
    }

    public function increment()
    {
        $id = $this->counter++;
    }

    public function generator(string $name)
    {
        $received = yield $name;
    }

    public function throwException(?string $name, \Exception $exception)
    {
        $value = $name ?? throw $exception;
    }

    public function shell()
    {
        $output = `git pull`;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector\Fixture;

final class KeepSideEffectOfAssignedExpr
{
    private int $counter = 0;

    private ?string $current = null;

    public function multipleAssign(array $items)
    {
        $count = 0;
        foreach ($items as $item) {
            $count += $item;
        }

        return $count;
    }

    public function propertyAssign(string $name)
    {
        $this->current = $name;
    }

    public function increment()
    {
        $this->counter++;
    }

    public function generator(string $name)
    {
        yield $name;
    }

    public function throwException(?string $name, \Exception $exception)
    {
        $name ?? throw $exception;
    }

    public function shell()
    {
        `git pull`;
    }
}

?>
