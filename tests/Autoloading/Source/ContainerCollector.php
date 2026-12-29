<?php

declare(strict_types=1);

namespace Rector\Tests\Autoloading\Source;

use PHPStan\DependencyInjection\Container;

final class ContainerCollector
{
    public static ?Container $container = null;
}
