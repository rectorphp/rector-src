<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipFirstClassCallableEventHandler
{
    public function run(\stdClass $emitter, ?\stdClass $nullableEmitter, array $dates)
    {
        \array_map(Event::on(...), $dates);
        \array_map(Event::off(...), $dates);
        \array_map($emitter->on(...), $dates);
        \array_map($emitter->addListener(...), $dates);
        \array_map($emitter->removeListener(...), $dates);
        \array_map($nullableEmitter?->on(...), $dates);
    }
}
