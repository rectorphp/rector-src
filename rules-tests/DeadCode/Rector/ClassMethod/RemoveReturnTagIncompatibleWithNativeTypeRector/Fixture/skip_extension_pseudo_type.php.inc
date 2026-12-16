<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveReturnTagIncompatibleWithNativeTypeRector\Fixture;

final class SkipExtensionPseudoType
{
    /**
     * @return view-string
     */
    public function getView(): string
    {
        return 'some-view';
    }

    /**
     * @return view-string|null
     */
    public function getNullableView(): string
    {
        return 'some-view';
    }
}
