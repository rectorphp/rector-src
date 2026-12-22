<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\RemoveAlwaysTrueIfConditionRector\Source\SomeKernel;

final class SkipClassConstant
{
    public function run(array $configuration, bool $isCli)
    {
        if (SomeKernel::VERSION_ID >= 70300) {
            $configuration['property_info'] = true;
        }

        if (SomeKernel::MAJOR_VERSION >= 6 && ! $isCli) {
            unset($configuration['enable_authenticator_manager']);
        }

        if (PHP_VERSION_ID >= 80100) {
            $configuration['enum'] = true;
        }

        return $configuration;
    }
}
