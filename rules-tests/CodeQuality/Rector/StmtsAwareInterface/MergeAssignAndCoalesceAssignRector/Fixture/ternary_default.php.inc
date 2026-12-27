<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class TernaryDefault
{
    public function run($cursor)
    {
        $value = $cursor->peek();
        $value ??= $cursor->isEnd() ? 'end' : 'middle';

        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class TernaryDefault
{
    public function run($cursor)
    {
        $value = $cursor->peek() ?? ($cursor->isEnd() ? 'end' : 'middle');

        return $value;
    }
}

?>
