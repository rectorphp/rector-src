<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

final class SkipNextReassignWithCallOnSuperglobal
{
    public function run($app)
    {
        $_SESSION = [];
        $_SESSION = $app->restoreSession();
    }
}
