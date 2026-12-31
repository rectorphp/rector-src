<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassLike\AddVoidReturnTypeWhereNoReturnRector\Fixture;

class SkipNonFinalEmpty
{
    public function getItem()
    {
    }

    protected function getValues()
    {
    }
}

abstract class SkipAbstractEmptyClass
{
    /**
     * @return string[]
     */
    public function getValues()
    {
    }
}

/**
 * @final
 */
class SkipFinalDocblock
{
    protected function someMethod()
    {
    }
}
