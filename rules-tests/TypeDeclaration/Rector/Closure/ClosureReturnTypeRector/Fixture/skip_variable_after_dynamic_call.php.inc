<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class SkipVariableAfterDynamicCall
{
    public function run(string $engine)
    {
        return function () use ($engine) {
            $resolver = new \ArrayObject();
            $this->{'register' . $engine}($resolver);

            return $resolver;
        };
    }

    private function registerFile(&$resolver): void
    {
        $resolver = null;
    }
}
