<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;

final class KeepJsonSerializableWithMethod extends Enum implements \JsonSerializable
{
    private const VIEW = 'view';

    public function jsonSerialize(): string
    {
        return 'custom';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Class_\MyCLabsClassToEnumRector\Fixture;

use MyCLabs\Enum\Enum;

enum KeepJsonSerializableWithMethod : string implements \JsonSerializable
{
    case VIEW = 'view';
    public function jsonSerialize(): string
    {
        return 'custom';
    }
}

?>
