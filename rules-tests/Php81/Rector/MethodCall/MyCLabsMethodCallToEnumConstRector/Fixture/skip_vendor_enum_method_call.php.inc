<?php

namespace Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\Fixture;

use Rector\Tests\Php81\Rector\MethodCall\MyCLabsMethodCallToEnumConstRector\Source\vendor\VendorEnum;

final class SkipVendorEnumMethodCall
{
    public function run(VendorEnum $vendorEnum)
    {
        $value = VendorEnum::LOW()->getValue();
        $key = VendorEnum::LOW()->getKey();

        $value = $vendorEnum->getValue();
        $key = $vendorEnum->getKey();

        $compare = $vendorEnum->equals(VendorEnum::LOW());
    }
}
