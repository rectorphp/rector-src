<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Source\MyAttribute;

#[MyAttribute(
    baz: [
        'first',
        'second',
    ],
    foo: ['read' => 'View', 'write' => 'Update'],
    bar: 'Category',
)]
#[MyAttribute(
    foo: ['read' => 'View', 'write' => 'Update'],
    baz: [
        'first',
        'second',
    ],
    bar: 'Category',
)]
#[MyAttribute(
    baz: [
        'first',
        'second',
    ],
    bar: 'Category',
    foo: ['read' => 'View', 'write' => 'Update'],
)]
#[MyAttribute(
    bar: 'Category',
    foo: ['read' => 'View', 'write' => 'Update']
)]
final class KeepMultiline
{
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Source\MyAttribute;

#[MyAttribute(
    foo: ['read' => 'View', 'write' => 'Update'],
    bar: 'Category',
    baz: [
        'first',
        'second',
    ],
)]
#[MyAttribute(
    foo: ['read' => 'View', 'write' => 'Update'],
    bar: 'Category',
    baz: [
        'first',
        'second',
    ],
)]
#[MyAttribute(
    foo: ['read' => 'View', 'write' => 'Update'],
    bar: 'Category',
    baz: [
        'first',
        'second',
    ],
)]
#[MyAttribute(
    foo: ['read' => 'View', 'write' => 'Update'],
    bar: 'Category'
)]
final class KeepMultiline
{
}

?>
