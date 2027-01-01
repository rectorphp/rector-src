<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use function App\some_function;

final class OnlyFunctionImport
{
    public function run(\Old\Logger $logger)
    {
        some_function();
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use function App\some_function;

final class OnlyFunctionImport
{
    public function run(\Modern\FileLogger $logger)
    {
        some_function();
    }
}
