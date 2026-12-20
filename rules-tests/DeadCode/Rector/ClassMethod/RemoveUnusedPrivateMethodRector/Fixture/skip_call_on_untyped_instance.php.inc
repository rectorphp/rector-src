<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipCallOnUntypedInstance
{
    public function __construct(private array $chain)
    {
    }

    public function isValid(): bool
    {
        // other instances of this class, from an array without a value type
        foreach ($this->chain as $cert) {
            if (! $cert->isSignedBy($this)) {
                return false;
            }
        }

        return true;
    }

    private function isSignedBy(self $issuer): bool
    {
        return $issuer !== $this;
    }
}
