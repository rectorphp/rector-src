<?php

namespace Rector\Tests\Php73\Rector\FuncCall\SetcookieRector\Fixture;

class SkipNamedArgs
{
    public function run(string $sessionId)
    {
        setcookie(name: 'session', value: $sessionId, path: '/', httponly: true);
        setcookie('session', $sessionId, path: '/', secure: true, httponly: true);
        setcookie('session', '', time() - 3600, secure: true, httponly: true);
        setrawcookie('session', $sessionId, 0, httponly: true);
    }
}
