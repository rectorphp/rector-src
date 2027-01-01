<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;

use function App\some_function;

final class FunctionImportsAfterClasses
{
    public function run(First $first, \Old\Logger $logger)
    {
        some_function();
        old_function();
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\First;
use Modern\FileLogger;

use function App\some_function;

final class FunctionImportsAfterClasses
{
    public function run(First $first, FileLogger $logger)
    {
        some_function();
        \Modern\new_function();
    }
}
