<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipNestedScope
{
    public function run()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $outer) {
            $closure = static function (): void {
                throw new \RuntimeException('closure');
            };

            $arrowFunction = static fn () => throw new \RuntimeException('arrow function');

            $object = new class {
                public function run(): void
                {
                    throw new \RuntimeException('anonymous class');
                }
            };
        }
    }
}
