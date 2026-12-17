<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

class SkipNonCallSideEffectInAssignedValue
{
    public function yieldValue()
    {
        $value = yield 1;
        $value = 5;

        return $value;
    }

    public function yieldFromValues()
    {
        $value = yield from [1, 2];
        $value = 5;

        return $value;
    }

    public function includeFile()
    {
        $value = include 'some_file.php';
        $value = 5;

        return $value;
    }

    public function shellExec()
    {
        $value = `touch some_file`;
        $value = 5;

        return $value;
    }

    public function printValue()
    {
        $value = print 'some text';
        $value = 5;

        return $value;
    }

    public function evalCode()
    {
        $value = eval('return 1;');
        $value = 5;

        return $value;
    }

    public function exitOnMissing(?int $input)
    {
        $value = $input ?? exit(1);
        $value = 5;

        return $value;
    }

    public function throwOnMissing(?int $input)
    {
        $value = $input ?? throw new \PhpParser\Error('missing');
        $value = 5;

        return $value;
    }
}
