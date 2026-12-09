<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class SkipUsedInNextIteration
{
    public function run(array $items)
    {
        $exception = null;
        foreach ($items as $item) {
            if ($exception !== null) {
                $this->log($exception);
            }

            try {
                $this->process($item);
            } catch (\RuntimeException $exception) {
            }
        }
    }

    private function process($item)
    {
    }

    private function log(\RuntimeException $exception)
    {
    }
}
