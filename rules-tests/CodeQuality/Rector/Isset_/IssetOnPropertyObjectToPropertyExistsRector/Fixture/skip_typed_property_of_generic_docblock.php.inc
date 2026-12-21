<?php

namespace Rector\Tests\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector\Fixture;

interface GenericNodeParent
{
}

/**
 * @template TParent of GenericNodeParent|null = null
 */
abstract class GenericNodeDefinition
{
}

/**
 * @template TParent of GenericNodeParent|null = null
 *
 * @extends GenericNodeDefinition<TParent>
 */
class SkipTypedPropertyOfGenericDocblock extends GenericNodeDefinition implements GenericNodeParent
{
    /**
     * @var GenericNodeDefinition<$this>
     */
    protected GenericNodeDefinition $prototype;

    public function hasNestedPrototype(): bool
    {
        // the property of the nested definition may be uninitialized
        return $this->prototype instanceof self && isset($this->prototype->prototype);
    }
}
