<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Source\MyAttribute;

#[MyAttribute(
    // baz note
    baz: 1,
    /** foo note */
    foo: 2,
    bar: 3,
)]
#[MyAttribute(bar: 2, /* first */ foo: 1)]
#[MyAttribute(
    bar: [
        1, // one
    ],
    foo: 2,
)]
#[MyAttribute(
    bar: 1,
    foo: 2,
    // closing note
)]
final class CommentAboveArg
{
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Source\MyAttribute;

#[MyAttribute(
    /** foo note */
    foo: 2,
    bar: 3,
    // baz note
    baz: 1,
)]
#[MyAttribute(/* first */ foo: 1, bar: 2)]
#[MyAttribute(
    foo: 2,
    bar: [
        1, // one
    ],
)]
#[MyAttribute(
    foo: 2,
    bar: 1,
    // closing note
)]
final class CommentAboveArg
{
}

?>
