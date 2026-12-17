<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnNeverTypeRector\Fixture;

class FinalMethodOnlyThrow
{
    final public function run()
    {
        throw new \RuntimeException('Not supported');
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnNeverTypeRector\Fixture;

class FinalMethodOnlyThrow
{
    final public function run(): never
    {
        throw new \RuntimeException('Not supported');
    }
}

?>
