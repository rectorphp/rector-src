<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUselessVarTagRector\Fixture;

/**
 * @phpstan-type SomeStatus 'open'|'closed'
 * @psalm-type SomeMask = int-mask<1, 2>
 */
final class SkipTypeAlias
{
    /**
     * @var SomeStatus
     */
    public ?string $status = 'open';

    /**
     * @var SomeMask
     */
    public ?int $mask = 0;
}
