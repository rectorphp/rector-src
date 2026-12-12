<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

class SkipGetterWithSideEffect
{
    private int $position = 0;

    public function run()
    {
        $this->printLine('line', $this->nextPosition());
        $this->printValue('line', $this->getPosition());
        $this->printObject('line', new SkipGetterWithSideEffectObject());
    }

    private function nextPosition(): int
    {
        return ++$this->position;
    }

    protected function getPosition(): int
    {
        return $this->position;
    }

    private function printLine(string $name, int $value)
    {
        echo $name;
    }

    private function printValue(string $name, int $value)
    {
        echo $name;
    }

    private function printObject(string $name, object $object)
    {
        echo $name;
    }
}

final class SkipGetterWithSideEffectObject
{
    public function __construct()
    {
        echo 'created';
    }
}
