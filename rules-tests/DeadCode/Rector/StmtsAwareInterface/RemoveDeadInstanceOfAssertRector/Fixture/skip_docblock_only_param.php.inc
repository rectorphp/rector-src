<?php

namespace Rector\Tests\DeadCode\Rector\StmtsAwareInterface\RemoveDeadInstanceOfAssertRector\Fixture;

use Rector\Tests\DeadCode\Rector\StmtsAwareInterface\RemoveDeadInstanceOfAssertRector\Source\UserRepository;

final class SkipDocblockOnlyParam
{
    /**
     * @param UserRepository $userRepository
     */
    public function run($userRepository): void
    {
        assert($userRepository instanceof UserRepository);
    }
}
