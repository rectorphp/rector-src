<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;

#[\AllowDynamicProperties, SomeAttribute]
final class DropUnsupportedInterfaceAndAttribute extends Enum implements \JsonSerializable, \Stringable
{
    private const VIEW = 'view';
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;

#[SomeAttribute]
enum DropUnsupportedInterfaceAndAttribute : string
{
    case VIEW = 'view';
}

?>
