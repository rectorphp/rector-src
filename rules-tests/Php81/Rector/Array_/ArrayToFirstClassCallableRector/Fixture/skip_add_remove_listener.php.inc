<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final class SkipAddRemoveListener
{
    public function run(EventDispatcherInterface $eventDispatcher)
    {
        $eventDispatcher->addListener('kernel.request', [$this, 'onRequest']);
        $eventDispatcher->removeListener('kernel.request', [$this, 'onRequest']);
    }

    public function onRequest($event)
    {
    }
}
