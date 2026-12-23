<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepBlankLinesMultilineParams
{
    public function run()
    {
        return $this->buildHead(1, 2);
    }

    private function buildHead(
        int $first,
        int $second,
    ): array {
        $head = [];

        return $head;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepBlankLinesMultilineParams
{
    public function run()
    {
        return $this->buildHead();
    }

    private function buildHead(): array {
        $head = [];

        return $head;
    }
}

?>
