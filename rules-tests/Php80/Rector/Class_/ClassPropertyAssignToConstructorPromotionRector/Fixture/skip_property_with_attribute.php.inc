<?php

declare(strict_types=1);

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

use JetBrains\PhpStorm\Deprecated;
use JetBrains\PhpStorm\Immutable;

final class SkipPropertyWithAttribute
{
    #[Immutable]
    public float $latitude;

    #[Immutable]
    #[Deprecated]
    public float $longitude;

    public function __construct(float $latitude, float $longitude)
    {
        $this->latitude = $latitude;
        $this->longitude = $longitude;

    }
}
?>
