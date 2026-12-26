<?php

namespace Rector\Tests\Php85\Rector\Class_\SleepToSerializeRector\Fixture;

final class SkipUnknownPropertyName
{
    private const string NAME = 'name';

    private $id;

    private $name;

    public function __sleep()
    {
        if ($this->id === null) {
            return ['name'];
        }

        return ['id', self::NAME];
    }
}
