<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInParentTryCatch
{
    public function run()
    {
        try {
            try {
                $this->first();
            } catch (\LogicException $exception) {
                $this->second();
            }
        } catch (\RuntimeException $exception) {
            $this->log($exception);
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class UsedInParentTryCatch
{
    public function run()
    {
        try {
            try {
                $this->first();
            } catch (\LogicException) {
                $this->second();
            }
        } catch (\RuntimeException $exception) {
            $this->log($exception);
        }
    }
}

?>
