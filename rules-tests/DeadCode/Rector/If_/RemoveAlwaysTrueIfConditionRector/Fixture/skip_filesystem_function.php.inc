<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

class SkipFilesystemFunction
{
    public function install(string $directory, string $target)
    {
        if (is_dir($directory)) {
            Folder::move($directory, $target);

            if (is_dir($directory)) {
                Folder::delete($directory);
            }
        }
    }
}
