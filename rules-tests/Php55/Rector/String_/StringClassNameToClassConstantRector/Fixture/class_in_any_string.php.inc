<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class ClassInAnyString
{
    const NOTE = 'Uses Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

    public $property = 'Uses Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

    public function run($value, $count)
    {
        static $cache = 'Uses Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

        echo 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        print 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

        $value .= 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        $value ??= 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

        if ($value === 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass') {
        }

        $text = $value ?? 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        $text = $value ? 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass' : 'none';
        $text = match ($value) {
            'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass' => 1,
            default => 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass',
        };
        $callback = fn () => 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        $text = "In Rector\\Tests\\Php55\\Rector\\String_\\StringClassNameToClassConstantRector\\Source\\AnotherClass";

        // left as they are
        $first = 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass'[0];
        $sum = $count + 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        $isA = is_a($value, 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        $text = "In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass";
        $text = "In Rector\\Tests\\Php55\\Rector\\String_\\StringClassNameToClassConstantRector\\Source\\AnotherClass\n";

        yield 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';

        return 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Fixture;

final class ClassInAnyString
{
    const NOTE = 'Uses ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

    public $property = 'Uses ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

    public function run($value, $count)
    {
        static $cache = 'Uses ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

        echo 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;
        print 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

        $value .= 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;
        $value ??= 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

        if ($value === 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class) {
        }

        $text = $value ?? 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;
        $text = $value ? 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class : 'none';
        $text = match ($value) {
            'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class => 1,
            default => 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class,
        };
        $callback = fn () => 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;
        $text = 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

        // left as they are
        $first = 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass'[0];
        $sum = $count + 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass';
        $isA = is_a($value, 'In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass');
        $text = "In Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass";
        $text = "In Rector\\Tests\\Php55\\Rector\\String_\\StringClassNameToClassConstantRector\\Source\\AnotherClass\n";

        yield 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;

        return 'In ' . \Rector\Tests\Php55\Rector\String_\StringClassNameToClassConstantRector\Source\AnotherClass::class;
    }
}

?>
