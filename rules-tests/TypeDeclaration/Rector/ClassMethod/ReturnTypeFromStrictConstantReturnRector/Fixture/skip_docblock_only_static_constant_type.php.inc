<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictConstantReturnRector\Fixture;

class SkipDocblockOnlyStaticConstantType
{
    /**
     * @var int|string
     */
    public const VALUE = 'value';

    public function run()
    {
        return static::VALUE;
    }
}
