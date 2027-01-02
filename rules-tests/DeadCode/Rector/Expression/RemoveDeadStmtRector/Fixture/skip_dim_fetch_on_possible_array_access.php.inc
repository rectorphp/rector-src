<?php

namespace Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Fixture;

use PHPUnit\Framework\TestCase;
use Rector\Tests\DeadCode\Rector\Expression\RemoveDeadStmtRector\Source\SomeArrayAccess;

final class SkipDimFetchOnPossibleArrayAccess extends TestCase
{
    public function unknown($entity)
    {
        $entity['foo'];
    }

    public function nullable(?SomeArrayAccess $someArrayAccess)
    {
        $someArrayAccess['foo'];
    }

    public function testMock()
    {
        $entity = $this->getMockBuilder(SomeArrayAccess::class)
            ->onlyMethods(['offsetGet'])
            ->getMock();

        $entity['foo'];
    }
}
