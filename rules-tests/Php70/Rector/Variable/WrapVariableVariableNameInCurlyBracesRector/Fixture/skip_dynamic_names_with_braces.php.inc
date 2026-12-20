<?php

namespace Rector\Tests\Php70\Rector\Variable\WrapVariableVariableNameInCurlyBracesRector\Fixture;

final class SkipDynamicNamesWithBraces
{
    public function run($object, string $name)
    {
        $this->{$name} = 1;
        $this->{ $name }();
        $object?->{$name};
        $object?->{$name . 'Suffix'}();
        $object->name;
        $object->name();
        self::$name();

        echo "$object->name $name";
    }
}
