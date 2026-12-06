<?php

namespace Rector\Tests\Removing\Rector\FuncCall\RemoveFuncCallArgRector\Fixture;

final class SkipFirstClassCallable
{
    public function run()
    {
        return ldap_close(...);
    }
}
