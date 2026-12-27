<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

use Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Source\SomeCallbackRegistry;

final class SkipParamReadAsArray
{
    public function run(SomeCallbackRegistry $someCallbackRegistry)
    {
        $someCallbackRegistry->register('row', [$this, 'name']);

        $someCallbackRegistry->register(callback: [$this, 'name'], name: 'row');

        $someCallbackRegistry->registerCallable([$this, 'name']);
    }

    public function name()
    {
    }
}
