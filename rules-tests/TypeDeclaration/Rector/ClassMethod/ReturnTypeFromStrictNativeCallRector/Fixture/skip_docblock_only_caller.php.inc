<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictNativeCallRector\Fixture;

final class SkipDocblockOnlyCaller
{
    /**
     * @param \DateTime $dateTime
     */
    public function run($dateTime)
    {
        return $dateTime->format('Y-m-d');
    }
}

?>
