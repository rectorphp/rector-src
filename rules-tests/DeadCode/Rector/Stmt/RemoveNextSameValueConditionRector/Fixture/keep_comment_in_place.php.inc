<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class KeepCommentInPlace
{
    public function run(bool $isNew, array $records)
    {
        if (!$isNew) {
            // Drop any site settings that are no longer being used
            foreach ($records as $record) {
                $record->delete();
            }
        }

        // Finally, deal with the existing categories...
        // =================================================================

        if (!$isNew) {
            // Get all of the category IDs in this group
            $categoryIds = [];
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

final class KeepCommentInPlace
{
    public function run(bool $isNew, array $records)
    {
        if (!$isNew) {
            // Drop any site settings that are no longer being used
            foreach ($records as $record) {
                $record->delete();
            }

            // Finally, deal with the existing categories...
            // =================================================================

            // Get all of the category IDs in this group
            $categoryIds = [];
        }
    }
}

?>
