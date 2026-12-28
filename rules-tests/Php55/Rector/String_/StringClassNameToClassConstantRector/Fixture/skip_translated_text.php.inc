<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class SkipTranslatedText
{
    public function run($name)
    {
        __('XML object is not instance of Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        $this->__('XML object is not instance of "\Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass".');
        $this?->__('Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        $this->helper()->__('XML object ' . 'is not Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        Translator::__('Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::' . $name);
    }
}
