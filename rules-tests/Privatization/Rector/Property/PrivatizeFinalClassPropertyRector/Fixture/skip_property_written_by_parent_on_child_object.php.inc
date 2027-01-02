<?php

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Fixture;

use Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source\AbstractKeyLoader;

final class SkipPropertyWrittenByParentOnChildObject extends AbstractKeyLoader
{
    protected $modulus;
}
