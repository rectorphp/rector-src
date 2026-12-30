<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInNestedCatch
{
    public function run()
    {
        try {
            $this->first();
        } catch (\LogicException $exception) {
            try {
                $this->second();
            } catch (\RuntimeException $exception) {
                $this->log($exception);
            }
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInNestedCatch
{
    public function run()
    {
        try {
            $this->first();
        } catch (\LogicException) {
            try {
                $this->second();
            } catch (\RuntimeException $exception) {
                $this->log($exception);
            }
        }
    }
}

?>
