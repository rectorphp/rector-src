<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipReassignedBeforeDimFetch
{
    public function normalizePath($path)
    {
        $segments = explode('/', $path);

        $path = [];
        foreach ($segments as $position => $segment) {
            if ($position === 0 || $path[$position - 1] !== $segment) {
                $path[$position] = $segment;
            }
        }

        return implode('/', $path);
    }
}
