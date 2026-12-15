<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

/**
 * @param  mixed  $target
 */
function skipParamDocumentedAsMixed($target): bool
{
    return isset($target['name']);
}
