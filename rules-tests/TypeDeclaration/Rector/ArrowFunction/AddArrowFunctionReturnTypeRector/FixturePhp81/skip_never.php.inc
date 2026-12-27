<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\FixturePhp81;

$run = fn () => throw new \InvalidArgumentException();
