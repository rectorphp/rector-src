<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepBlankLines
{
    public function run()
    {
        return $this->buildHead(1);
    }

    private function buildHead(int $notUsed): array
    {
        $head = [];

        if (rand()) {
            $head['a'] = 1;
        }

        return $head;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class KeepBlankLines
{
    public function run()
    {
        return $this->buildHead();
    }

    private function buildHead(): array
    {
        $head = [];

        if (rand()) {
            $head['a'] = 1;
        }

        return $head;
    }
}

?>
