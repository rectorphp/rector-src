<?php

namespace Rector\Tests\Php84\Rector\FuncCall\AddEscapeArgumentRector;

final class SkipDocblockOnlySplFileObject
{
    /**
     * @param \SplFileObject $file
     */
    public function run($file, $a)
    {
        $file->fputcsv($a);
    }
}

?>
