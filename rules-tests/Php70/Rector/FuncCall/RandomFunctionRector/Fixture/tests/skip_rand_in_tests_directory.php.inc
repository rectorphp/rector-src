<?php

namespace Rector\Tests\Php70\Rector\FuncCall\RandomFunctionRector\Fixture\tests;

trait CreatesUsers
{
    public function createUserCount(): int
    {
        return rand(1, 10);
    }
}
