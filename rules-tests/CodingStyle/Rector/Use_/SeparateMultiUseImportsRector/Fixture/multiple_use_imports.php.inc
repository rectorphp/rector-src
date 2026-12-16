<?php

namespace Rector\Tests\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector\Fixture;

use A, B;
use C;
use D, E;

class MultipleUseImports
{
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector\Fixture;

use A;
use B;
use C;
use D;
use E;

class MultipleUseImports
{
}

?>
