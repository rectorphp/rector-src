<?php

declare(strict_types=1);

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source;

use Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Fixture\SkipPropertyWrittenByParentOnChildObject;

abstract class AbstractKeyLoader
{
    public static function load(string $modulus): static
    {
        $key = new SkipPropertyWrittenByParentOnChildObject();
        $key->modulus = $modulus;

        return $key;
    }
}
