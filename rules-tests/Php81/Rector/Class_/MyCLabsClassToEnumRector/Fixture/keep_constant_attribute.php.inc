<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;

final class KeepConstantAttribute extends Enum
{
    #[SomeAttribute]
    private const VIEW = 'view';
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;

enum KeepConstantAttribute : string
{
    #[SomeAttribute]
    case VIEW = 'view';
}

?>
