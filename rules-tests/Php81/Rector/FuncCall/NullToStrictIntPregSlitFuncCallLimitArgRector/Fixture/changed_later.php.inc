<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictIntPregSlitFuncCallLimitArgRector\Fixture;

final class ChangedLater
{
    public function run(string $text, ?int $limit)
    {
        $max = null;
        $split = function () use ($text, &$max) {
            return preg_split('/,/', $text, $max);
        };

        $max = $limit ?? 2;

        return $split();
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\FuncCall\NullToStrictIntPregSlitFuncCallLimitArgRector\Fixture;

final class ChangedLater
{
    public function run(string $text, ?int $limit)
    {
        $max = null;
        $split = function () use ($text, &$max) {
            return preg_split('/,/', $text, $max ?? 0);
        };

        $max = $limit ?? 2;

        return $split();
    }
}

?>
