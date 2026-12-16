<?php

namespace Rector\Tests\DeadCode\Rector\If_\UnwrapFutureCompatibleIfPhpVersionRector\Fixture;

use Rector\Tests\DeadCode\Rector\If_\UnwrapFutureCompatibleIfPhpVersionRector\Source\SomeLibrary;

class SkipLibraryVersion
{
    public function run()
    {
        if (version_compare(SomeLibrary::VERSION, '13.0.0', '>=')) {
            return 'new library';
        } else {
            return 'old library';
        }
    }
}

?>
