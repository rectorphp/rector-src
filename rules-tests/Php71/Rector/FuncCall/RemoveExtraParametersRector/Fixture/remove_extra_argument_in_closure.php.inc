<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

final class RemoveExtraArgumentInClosure
{
    public function run(array $items): array
    {
        return array_map(function ($item) {
            return $this->format($item, 'extra');
        }, $items);
    }

    private function format($item): string
    {
        return (string) $item;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

final class RemoveExtraArgumentInClosure
{
    public function run(array $items): array
    {
        return array_map(function ($item) {
            return $this->format($item);
        }, $items);
    }

    private function format($item): string
    {
        return (string) $item;
    }
}

?>
