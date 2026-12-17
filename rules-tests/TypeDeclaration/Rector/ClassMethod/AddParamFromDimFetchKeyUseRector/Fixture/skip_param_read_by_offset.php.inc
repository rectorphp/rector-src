<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamFromDimFetchKeyUseRector\Fixture;

final class SkipParamReadByOffset
{
    private const CATEGORIES = [
        '1' => 'Audio',
        '101' => 'Music',
    ];

    private function renderCategory($category)
    {
        return self::CATEGORIES[$category[0]] . ' > ' . self::CATEGORIES[$category];
    }
}
