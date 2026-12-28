<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipCheckedInLoopCondition
{
    public function inWhile($file)
    {
        while ($file) {
            echo $file['path'];
            $file = $this->next();
        }
    }

    public function inDoWhile($file)
    {
        do {
            echo $file['path'];
            $file = $this->next();
        } while ($file);
    }

    public function inFor($file)
    {
        for ($i = 0; $file; ++$i) {
            echo $file['path'];
            $file = $this->next();
        }
    }

    public function inLogicalAnd($file)
    {
        $file and print $file['path'];
    }

    private function next()
    {
        return null;
    }
}
