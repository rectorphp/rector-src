<?php

namespace Rector\Tests\Php73\Rector\FuncCall\SetcookieRector\Fixture;

class SkipUnpackedArgs
{
    public function run(string $sessionId, array $options)
    {
        setcookie('session', $sessionId, 3600, ...$options);
    }
}
