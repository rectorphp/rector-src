<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class MergeMethodCall
{
    public function run($cursor)
    {
        $charBefore   = $cursor->peek(-1);
        $charBefore ??= "\n";

        $cursor->advance();

        $charAfter = $cursor->getCurrentCharacter();
        $charAfter ??= "\n";

        return [$charBefore, $charAfter];
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class MergeMethodCall
{
    public function run($cursor)
    {
        $charBefore   = $cursor->peek(-1) ?? "\n";

        $cursor->advance();

        $charAfter = $cursor->getCurrentCharacter() ?? "\n";

        return [$charBefore, $charAfter];
    }
}

?>
