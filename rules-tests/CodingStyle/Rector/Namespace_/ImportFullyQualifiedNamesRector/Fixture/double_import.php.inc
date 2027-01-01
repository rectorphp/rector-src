<?php

namespace Rector\Tests\CodingStyle\Rector\Namespace_\ImportFullyQualifiedNamesRector\Fixture;

use Me\Properly;

class AlreadyWithDoubleImport
{
    public function create()
    {
          return new \SomeAnother\AnotherClass;
    }

    public function createTheSame()
    {
        return new \SomeAnother\AnotherClass;
    }

    public function emulate()
    {
        return new \SomeAnother\YetAnotherClass;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Namespace_\ImportFullyQualifiedNamesRector\Fixture;

use Me\Properly;
use SomeAnother\AnotherClass;
use SomeAnother\YetAnotherClass;

class AlreadyWithDoubleImport
{
    public function create()
    {
          return new AnotherClass;
    }

    public function createTheSame()
    {
        return new AnotherClass;
    }

    public function emulate()
    {
        return new YetAnotherClass;
    }
}

?>
