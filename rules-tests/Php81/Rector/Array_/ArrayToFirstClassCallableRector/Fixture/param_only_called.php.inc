<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

use Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Source\SomeCallbackRegistry;

final class ParamOnlyCalled
{
    public function run(SomeCallbackRegistry $someCallbackRegistry)
    {
        $someCallbackRegistry->call([$this, 'name'], []);
    }

    public function name()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

use Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Source\SomeCallbackRegistry;

final class ParamOnlyCalled
{
    public function run(SomeCallbackRegistry $someCallbackRegistry)
    {
        $someCallbackRegistry->call($this->name(...), []);
    }

    public function name()
    {
    }
}

?>
