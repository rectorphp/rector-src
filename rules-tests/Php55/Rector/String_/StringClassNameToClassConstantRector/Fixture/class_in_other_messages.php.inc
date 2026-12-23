<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\TestCase;

final class ClassInOtherMessages extends TestCase
{
    public function test($logger)
    {
        $logger->info('Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass failed');
        $this->expectExceptionMessageMatches('#Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\\\\Source\\\\AnotherClass#');
        $this->expectExceptionMessage('Unknown Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\MissingClass failed');
        $this->expectExceptionMessage('In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass\\ namespace');
        $this->expectExceptionMessage('In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClassLine');
        $message = 'The Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass failed';
    }

    public function provideData(): array
    {
        return [['Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass failed']];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

use PHPUnit\Framework\TestCase;

final class ClassInOtherMessages extends TestCase
{
    public function test($logger)
    {
        $logger->info(\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . ' failed');
        $this->expectExceptionMessageMatches('#Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\\\\Source\\\\AnotherClass#');
        $this->expectExceptionMessage('Unknown Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\MissingClass failed');
        $this->expectExceptionMessage('In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass\\ namespace');
        $this->expectExceptionMessage('In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClassLine');
        $message = 'The ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . ' failed';
    }

    public function provideData(): array
    {
        return [[\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class . ' failed']];
    }
}

?>
