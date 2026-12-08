<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class SkipBehaviorEventsMethod
{
    public function events(): array
    {
        return [
            'afterPropagate' => [$this, 'handleSave'],
            'afterDelete' => [$this, 'handleDelete'],
        ];
    }

    public function handleSave($event)
    {
    }

    public function handleDelete($event)
    {
    }
}
