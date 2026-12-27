<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class KeepCommentAboveAssign
{
    public function run($cursor)
    {
        // previous character
        $value = $cursor->peek();
        $value ??= 'default';

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class KeepCommentAboveAssign
{
    public function run($cursor)
    {
        // previous character
        $value = $cursor->peek() ?? 'default';

        return $value;
    }
}

?>
