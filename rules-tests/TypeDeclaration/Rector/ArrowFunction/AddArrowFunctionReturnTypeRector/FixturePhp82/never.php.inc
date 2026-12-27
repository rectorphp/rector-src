<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\FixturePhp82;

$run = fn () => throw new \InvalidArgumentException();

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\FixturePhp82;

$run = fn (): never => throw new \InvalidArgumentException();

?>
