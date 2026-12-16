<?php

declare(strict_types=1);

namespace Rector\Tests\Issues\ImportCopiedPartialName\Source;

use Rector\Tests\Issues\ImportCopiedPartialName\Source\Sub;

abstract class ParentWithPartialName
{
    public function __construct(Sub\SomeDependency $someDependency)
    {
    }
}
