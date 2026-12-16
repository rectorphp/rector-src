<?php

namespace Rector\Tests\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector\Fixture;

use function foo, bar;
use const X, Y;

class FunctionAndConstImports
{
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector\Fixture;

use function foo;
use function bar;
use const X;
use const Y;

class FunctionAndConstImports
{
}

?>
