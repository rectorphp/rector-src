<?php

declare(strict_types=1);

namespace Rector\Tests\Issues\ScopeNotAvailable\Source;

final class NarrowChecker
{
    public function check(mixed $item): bool
    {
        return $item !== null;
    }
}
