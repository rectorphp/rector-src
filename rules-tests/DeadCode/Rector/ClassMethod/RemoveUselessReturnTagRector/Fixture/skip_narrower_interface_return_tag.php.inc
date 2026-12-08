<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

use Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source\ProfileServiceInterface;

final class SkipNarrowerInterfaceReturnTag implements ProfileServiceInterface
{
    /**
     * @return array
     */
    public function getProfileURIs(): array
    {
        return [];
    }
}
