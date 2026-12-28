<?php

namespace Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Fixture;

use Rector\Tests\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector\Source\MyAttribute;

#[MyAttribute(
    baz: 1, // baz note
    // above foo
    foo: 2,
    bar: 3, # bar note
)]
#[MyAttribute(
    bar: 1,
    foo: 2 // foo note
)]
#[MyAttribute( // attribute note
    bar: 1,
    foo: 2,
)]
#[MyAttribute(
    1, // positional note
    baz: 2,
    bar: 3,
)]
#[MyAttribute(bar: 1, // bar note
    foo: 2)]
#[MyAttribute(bar: 1, foo: 2 /* foo note */)]
#[MyAttribute(
    bar: 1 /* bar note */,
    foo: 2,
)]
final class SkipCommentBehindArg
{
}
