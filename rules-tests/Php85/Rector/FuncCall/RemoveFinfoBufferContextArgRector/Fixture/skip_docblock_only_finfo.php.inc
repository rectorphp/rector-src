<?php

declare(strict_types=1);

namespace Rector\Tests\Php85\Rector\FuncCall\RemoveFinfoBufferContextArgRector\Fixture;

/**
 * @param \finfo $finfo
 */
function skipDocblockOnlyFinfo($finfo, $fileContents, $context): void
{
    $finfo->buffer($fileContents, FILEINFO_NONE, $context);
}

?>
