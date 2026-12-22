<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\TestCase;

final class ClassInExpectedMessage extends TestCase
{
    public function test()
    {
        $this->expectExceptionMessage('The "Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::run()" method failed');
        $this->expectUserDeprecationMessage('Passing "\\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass" to "Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture\ClassInExpectedMessage" is deprecated');
        self::expectExceptionMessage("Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass");
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\TestCase;

final class ClassInExpectedMessage extends TestCase
{
    public function test()
    {
        $this->expectExceptionMessage('The "' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . '::run()" method failed');
        $this->expectUserDeprecationMessage('Passing "\\' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . '" to "' . self::class . '" is deprecated');
        self::expectExceptionMessage(\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class);
    }
}

?>
