<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInOtherCatch
{
    public function run()
    {
        try {
            $this->first();
        } catch (\LogicException $exception) {
            $this->log($exception);
        }

        try {
            $this->second();
        } catch (\RangeException $exception) {
            return false;
        } catch (\RuntimeException $exception) {
            $this->log($exception);
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInOtherCatch
{
    public function run()
    {
        try {
            $this->first();
        } catch (\LogicException $exception) {
            $this->log($exception);
        }

        try {
            $this->second();
        } catch (\RangeException) {
            return false;
        } catch (\RuntimeException $exception) {
            $this->log($exception);
        }
    }
}

?>
