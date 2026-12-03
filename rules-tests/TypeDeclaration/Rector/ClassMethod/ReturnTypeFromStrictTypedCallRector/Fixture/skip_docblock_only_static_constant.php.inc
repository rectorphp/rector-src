<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedCallRector\Fixture;

class SkipDocblockOnlyStaticConstant
{
    /**
     * @var int
     */
    public const VALUE = 0;

    public function getData()
    {
        if (rand(0, 1)) {
            return static::VALUE;
        }

        return $this->getInt();
    }

    public function getInt(): int
    {
        return 1;
    }
}

?>
