<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class SkipArgWithSideEffect
{
    private int $position = 0;

    public function shift(array $queue)
    {
        while ($queue !== []) {
            $this->printLine('line', array_shift($queue));
        }
    }

    public function increment()
    {
        $this->printPosition('line', ++$this->position);

        return $this->position;
    }

    public function methodCall()
    {
        $this->printResult('line', $this->save());
    }

    private function printLine(string $name, $value)
    {
        echo $name;
    }

    private function printPosition(string $name, int $position)
    {
        echo $name;
    }

    private function printResult(string $name, bool $result)
    {
        echo $name;
    }

    private function save(): bool
    {
        return file_put_contents('data.txt', 'content') !== false;
    }
}
