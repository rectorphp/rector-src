<?php

declare(strict_types=1);

namespace Rector\Tests\Set\ValueObject;

use PHPUnit\Framework\TestCase;
use Rector\Bridge\SetRectorsResolver;
use Rector\Set\ValueObject\LevelSetList;
use ReflectionClass;

final class LevelSetListTest extends TestCase
{
    public function testConstantsLeadToEmptySet(): void
    {
        $levelSetListReflectionClass = new ReflectionClass(LevelSetList::class);

        $setFilePaths = $levelSetListReflectionClass->getConstants();
        $this->assertNotEmpty($setFilePaths);

        $setRectorsResolver = new SetRectorsResolver();

        foreach ($setFilePaths as $setFilePath) {
            $this->assertFileExists($setFilePath);
            $this->assertSame([], $setRectorsResolver->resolveFromFilePathIncludingConfiguration($setFilePath));
        }
    }
}
