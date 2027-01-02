<?php

namespace Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Fixture;

use Rector\Tests\Privatization\Rector\Property\PrivatizeFinalClassPropertyRector\Source\AbstractStaticDynamicReader;

final class SkipStaticPropertyReadDynamicallyByParent extends AbstractStaticDynamicReader
{
    protected static $title;
}
