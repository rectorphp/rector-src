<?php

namespace Rector\Tests\Issues\ThrowWithPreviousNonCapturingCatch\Fixture;

final class Fixture
{
    public function run()
    {
        try {
            $this->hash();
        } catch (\Error) {
            throw new \RuntimeException('Hashing not supported.');
        }
    }

    private function hash()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\ThrowWithPreviousNonCapturingCatch\Fixture;

final class Fixture
{
    public function run()
    {
        try {
            $this->hash();
        } catch (\Error $e) {
            throw new \RuntimeException('Hashing not supported.', previous: $e);
        }
    }

    private function hash()
    {
    }
}

?>
