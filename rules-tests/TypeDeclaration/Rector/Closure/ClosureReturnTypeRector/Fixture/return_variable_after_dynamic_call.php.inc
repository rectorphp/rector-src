<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ReturnVariableAfterDynamicCall
{
    public function run(string $engine)
    {
        return function () use ($engine) {
            $resolver = new \ArrayObject();
            $this->{'register' . $engine}($resolver);

            return $resolver;
        };
    }

    private function registerFile(\ArrayObject $resolver): void
    {
        $resolver['file'] = true;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ReturnVariableAfterDynamicCall
{
    public function run(string $engine)
    {
        return function () use ($engine): \ArrayObject {
            $resolver = new \ArrayObject();
            $this->{'register' . $engine}($resolver);

            return $resolver;
        };
    }

    private function registerFile(\ArrayObject $resolver): void
    {
        $resolver['file'] = true;
    }
}

?>
