<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipCheckedInCondition
{
    public function inIf($file)
    {
        if ($file) {
            return $file['path'];
        }

        return '';
    }

    public function negated($file)
    {
        if (! $file) {
            return '';
        }

        return $file['path'];
    }

    public function inTernary($file)
    {
        return $file ? $file['path'] : '';
    }

    public function inBooleanAnd($file)
    {
        return $file && $file['path'] !== '';
    }
}
