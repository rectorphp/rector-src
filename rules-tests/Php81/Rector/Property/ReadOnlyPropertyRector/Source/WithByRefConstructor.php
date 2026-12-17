<?php

declare(strict_types=1);

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Source;

final class WithByRefConstructor
{
    public function __construct(&$output)
    {
    }
}
