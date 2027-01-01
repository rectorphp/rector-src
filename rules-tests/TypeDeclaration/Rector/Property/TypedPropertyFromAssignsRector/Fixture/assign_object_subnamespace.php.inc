<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use PhpParser\Node;

final class AssignObjectSubnamespace
{
    private $int;

    public function __construct()
    {
        $this->int = new Node\Scalar\Int_(1);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use PhpParser\Node;
use PhpParser\Node\Scalar\Int_;

final class AssignObjectSubnamespace
{
    private Int_ $int;

    public function __construct()
    {
        $this->int = new Node\Scalar\Int_(1);
    }
}

?>
