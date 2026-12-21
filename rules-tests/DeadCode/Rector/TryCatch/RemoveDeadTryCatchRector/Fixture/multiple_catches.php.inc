<?php

namespace Rector\Tests\DeadCode\Rector\TryCatch\RemoveDeadTryCatchRector\Fixture;

use OutOfBoundsException;
use RuntimeException;

class MultipleCatches
{
    public function run($items)
    {
        try {
            $this->delete($items);
        } catch (OutOfBoundsException $exception) {
            throw $exception;
        } catch (RuntimeException $runtimeException) {
            throw $runtimeException;
        }
    }

    private function delete($items)
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\TryCatch\RemoveDeadTryCatchRector\Fixture;

use OutOfBoundsException;
use RuntimeException;

class MultipleCatches
{
    public function run($items)
    {
        $this->delete($items);
    }

    private function delete($items)
    {
    }
}

?>
