<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class OtherCalls
{
    public function run($cursor)
    {
        $first = strrchr($cursor, '.');
        $first ??= 'first';

        $second = self::create();
        $second ??= 'second';

        $third = $cursor?->next();
        $third ??= 'third';

        return [$first, $second, $third];
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\StmtsAwareInterface\MergeAssignAndCoalesceAssignRector\Fixture;

final class OtherCalls
{
    public function run($cursor)
    {
        $first = strrchr($cursor, '.') ?? 'first';

        $second = self::create() ?? 'second';

        $third = $cursor?->next() ?? 'third';

        return [$first, $second, $third];
    }
}

?>
