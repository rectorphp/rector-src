<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveTestsOverriddenPrivateMethodParameterRector\Fixture;

use PHPUnit\Framework\TestCase;

final class SkipArgWithSideEffect extends TestCase
{
    public function run(array $queue)
    {
        return $this->create(array_shift($queue));
    }

    private function create($value)
    {
        $value = 500;

        return $value;
    }
}
