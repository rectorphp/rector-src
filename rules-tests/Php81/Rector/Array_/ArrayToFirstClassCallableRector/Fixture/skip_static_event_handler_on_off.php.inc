<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipStaticEventHandlerOnOff
{
    public function setUp()
    {
        Event::on(\stdClass::class, 'registerWidgetTypes', [$this, 'registerWidgetTypes']);
    }

    public function tearDown()
    {
        Event::off(\stdClass::class, 'registerWidgetTypes', [$this, 'registerWidgetTypes']);
    }

    public function registerWidgetTypes($event)
    {
    }
}
