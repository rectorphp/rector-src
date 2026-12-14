<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\InlineIsAInstanceOfRector\Fixture;

use Rector\Tests\CodeQuality\Rector\FuncCall\InlineIsAInstanceOfRector\Source\SomeType;

/**
 * @template T of SomeType
 */
abstract class SkipStaticClassConstant
{
    /**
     * @var class-string<T>
     */
    protected const RECORD_TYPE = SomeType::class;

    public function run(object $object)
    {
        return is_a($object, static::RECORD_TYPE);
    }
}
