<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\AddClosureNeverReturnTypeRector\Fixture;

use Exception;

class VoidInNonFinalClass
{
    public function run(string $filename)
    {
        set_error_handler(function ($errno, $errstr) use ($filename): void {
            throw new Exception("Failed to open '$filename': $errstr");
        });
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\AddClosureNeverReturnTypeRector\Fixture;

use Exception;

class VoidInNonFinalClass
{
    public function run(string $filename)
    {
        set_error_handler(function ($errno, $errstr) use ($filename): never {
            throw new Exception("Failed to open '$filename': $errstr");
        });
    }
}

?>
