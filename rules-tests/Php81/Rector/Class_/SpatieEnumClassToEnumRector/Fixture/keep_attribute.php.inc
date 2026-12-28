<?php

namespace Rector\Tests\Php81\Rector\Class_\SpatieEnumClassToEnumRector\Fixture;

use Rector\Tests\Php81\Rector\Class_\SpatieEnumClassToEnumRector\Source\SomeAttribute;
use Spatie\Enum\Enum;

/**
 * @method static self draft()
 */
#[SomeAttribute]
class KeepAttribute extends Enum
{
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Class_\SpatieEnumClassToEnumRector\Fixture;

use Rector\Tests\Php81\Rector\Class_\SpatieEnumClassToEnumRector\Source\SomeAttribute;
use Spatie\Enum\Enum;

#[SomeAttribute]
enum KeepAttribute : string
{
    case DRAFT = 'draft';
}

?>
