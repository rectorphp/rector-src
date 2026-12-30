<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class SkipUsedLaterInParentCatch
{
    public function run()
    {
        try {
            $this->first();
        } catch (\LogicException $exception) {
            try {
                $this->second();
            } catch (\RuntimeException $exception) {
            }

            $this->log($exception);
        }
    }
}
