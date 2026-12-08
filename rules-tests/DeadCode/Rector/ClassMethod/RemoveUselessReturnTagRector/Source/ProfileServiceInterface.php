<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Source;

interface ProfileServiceInterface
{
    /**
     * @return string[]
     */
    public function getProfileURIs(): array;
}
