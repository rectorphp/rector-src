<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector\Source;

class SomeParentWithAttributedMethod
{
    #[\Deprecated]
    public function run(int $amount): int
    {
        return $amount;
    }
}
