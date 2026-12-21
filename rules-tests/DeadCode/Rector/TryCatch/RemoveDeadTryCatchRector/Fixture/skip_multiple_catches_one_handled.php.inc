<?php

namespace Rector\Tests\DeadCode\Rector\TryCatch\RemoveDeadTryCatchRector\Fixture;

use Exception;
use OutOfBoundsException;

class SkipMultipleCatchesOneHandled
{
    public function run($items)
    {
        // the rethrow keeps OutOfBoundsException from the broader catch below
        try {
            $this->delete($items);
        } catch (OutOfBoundsException $exception) {
            throw $exception;
        } catch (Exception $exception) {
            $this->log($exception);
        }
    }

    private function delete($items)
    {
    }

    private function log(Exception $exception)
    {
    }
}
