<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class ClassInTranslatedTextValue
{
    public function run()
    {
        $this->__('Missing %s', 'Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        $this->__('Missing %s', 'the Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class ClassInTranslatedTextValue
{
    public function run()
    {
        $this->__('Missing %s', \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class);
        $this->__('Missing %s', 'the ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class);
    }
}

?>
