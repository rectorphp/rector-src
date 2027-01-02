<?php

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Fixture;

use Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source\AbstractDynamicReader;

final class SkipPropertyReadDynamicallyByParent extends AbstractDynamicReader
{
    protected $title;
}
