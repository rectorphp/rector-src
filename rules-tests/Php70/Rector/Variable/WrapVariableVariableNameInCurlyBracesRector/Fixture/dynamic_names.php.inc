<?php

namespace Rector\Tests\Php70\Rector\Variable\WrapVariableVariableNameInCurlyBracesRector\Fixture;

final class DynamicNames
{
    public function run($object, string $name, array $values)
    {
        $this->$name = 1;
        $this->$name($values);
        $object?->$name;
        $object?->$name();

        echo $object->$name['key'];
        echo "value {$object->$name}";

        $object
            ->$name(
                $values, // first
                'second',
            )
            ->next()
            ->$name(...);

        return [$object->$name->$name, isset($object->$name)];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php70\Rector\Variable\WrapVariableVariableNameInCurlyBracesRector\Fixture;

final class DynamicNames
{
    public function run($object, string $name, array $values)
    {
        $this->{$name} = 1;
        $this->{$name}($values);
        $object?->{$name};
        $object?->{$name}();

        echo $object->{$name}['key'];
        echo "value {$object->{$name}}";

        $object
            ->{$name}(
                $values, // first
                'second',
            )
            ->next()
            ->{$name}(...);

        return [$object->{$name}->{$name}, isset($object->{$name})];
    }
}

?>
