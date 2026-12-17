<?php

declare(strict_types=1);

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

use Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Source\WithByRefConstructor;

final class SkipNewByRef
{
    public function __construct(
        private object $output
    ) {
    }

    public function prepare(): WithByRefConstructor
    {
        return new WithByRefConstructor($this->output);
    }
}
