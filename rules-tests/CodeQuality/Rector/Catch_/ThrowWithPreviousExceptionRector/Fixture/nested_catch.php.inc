<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NestedCatch
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $outer) {
            try {
                $someCode = 2;
            } catch (\RuntimeException $inner) {
                throw new \RuntimeException('inner');
            }

            throw new \RuntimeException('outer');
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class NestedCatch
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $outer) {
            try {
                $someCode = 2;
            } catch (\RuntimeException $inner) {
                throw new \RuntimeException('inner', previous: $inner);
            }

            throw new \RuntimeException('outer', previous: $outer);
        }
    }
}

?>
