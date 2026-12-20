<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

/**
 * A mixin, e.g. Builder::mixin(new SkipMixinClosureCallingMacro()):
 * the closures are bound to the builder, so $this->join() is the macro, which returns the builder
 */
final class SkipMixinClosureCallingMacro
{
    public function leftJoin(): \Closure
    {
        return function (string $table) {
            return $this->join($table, 'left');
        };
    }

    public function join(): \Closure
    {
        return function (string $table, string $type = 'inner'): object {
            return $this;
        };
    }
}
