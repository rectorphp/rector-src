<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector\Fixture;

final class SkipCallOnObjectInstance
{
    /**
     * @param object[] $chain
     */
    public function isValid(array $chain): bool
    {
        foreach ($chain as $cert) {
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
