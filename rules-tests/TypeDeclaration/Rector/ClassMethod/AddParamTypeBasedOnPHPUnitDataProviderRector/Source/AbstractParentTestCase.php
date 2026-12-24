<?php

declare(strict_types=1);

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeBasedOnPHPUnitDataProviderRector\Source;

use PHPUnit\Framework\TestCase;

abstract class AbstractParentTestCase extends TestCase
{
    public function test($value)
    {
    }
}
