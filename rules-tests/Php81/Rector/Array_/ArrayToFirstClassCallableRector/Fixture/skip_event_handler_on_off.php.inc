<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipEventHandlerOnOff
{
    public function run($projectConfig)
    {
        $projectConfig->on('addItem', [$this, 'onStartProcessingItem'], ['label' => 'adding'], false);
        $projectConfig->off('addItem', [$this, 'onStartProcessingItem']);
        $projectConfig?->off('addItem', [$this, 'onStartProcessingItem']);
    }

    public function onStartProcessingItem($event)
    {
    }
}
