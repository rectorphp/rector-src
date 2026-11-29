<?php

namespace Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\Fixture;

use Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\Source\vendor\VendorEnum;

final class SkipVendorEnumStaticCall
{
    public function __construct(
        private readonly VendorEnum $vendorEnum
    ) {
    }

    public static function create(): self
    {
        return new self(VendorEnum::LOW());
    }
}
