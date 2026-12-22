<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

function createAnonymousWithPrivateAndProtected()
{
    return new class {
        public function run()
        {
            return 1;
        }

        protected function prepare()
        {
        }

        private function reset()
        {
        }
    };
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector\Fixture;

function createAnonymousWithPrivateAndProtected()
{
    return new class {
        public function run()
        {
            return 1;
        }
    };
}

?>
