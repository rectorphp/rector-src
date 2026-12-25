<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveTypedPropertyDeadInstanceOfRector\Fixture;

final class SkipNonTypedPropertyFilledByNullableCall
{
    /**
     * @var \stdClass
     */
    public $admin;

    public function __construct()
    {
        $this->admin = $this->getIdentity();
    }

    public function run()
    {
        if (! $this->admin instanceof \stdClass) {
            throw new \RuntimeException();
        }

        return $this->admin;
    }

    private function getIdentity(): ?\stdClass
    {
        return mt_rand(0, 1) ? new \stdClass() : null;
    }
}
