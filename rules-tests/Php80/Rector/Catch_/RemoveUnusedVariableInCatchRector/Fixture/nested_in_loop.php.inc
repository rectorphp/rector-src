<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class NestedInLoop
{
    public function run(array $items)
    {
        foreach ($items as $item) {
            if ($item) {
                try {
                    $this->process($item);
                } catch (\RuntimeException $exception) {
                }
            }
        }

        return true;
    }

    private function process($item)
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class NestedInLoop
{
    public function run(array $items)
    {
        foreach ($items as $item) {
            if ($item) {
                try {
                    $this->process($item);
                } catch (\RuntimeException) {
                }
            }
        }

        return true;
    }

    private function process($item)
    {
    }
}

?>
