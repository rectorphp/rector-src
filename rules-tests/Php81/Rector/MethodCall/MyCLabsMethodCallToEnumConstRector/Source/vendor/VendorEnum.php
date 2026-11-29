<?php

declare(strict_types=1);

namespace Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\Source\vendor;

use MyCLabs\Enum\Enum;

/**
 * @method static VendorEnum LOW()
 */
class VendorEnum extends Enum
{
    const LOW = 'low';
}
