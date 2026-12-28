<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\WithLabel;

#[SomeAttribute]
final class KeepInterfaceAndAttribute extends Enum implements WithLabel
{
    private const VIEW = 'view';

    public function getLabel(): string
    {
        return 'label';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\SomeAttribute;
use Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Source\WithLabel;

#[SomeAttribute]
enum KeepInterfaceAndAttribute : string implements WithLabel
{
    case VIEW = 'view';
    public function getLabel(): string
    {
        return 'label';
    }
}

?>
