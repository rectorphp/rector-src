<?php

namespace Rector\Tests\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector\Fixture;

final class ThrowAfterExhaustiveSwitchInPropertyHook
{
    public function __construct(
        private iterable $iterable
    ) {
    }

    public \Iterator $iterator {
        get {
            switch (true) {
                case $this->iterable instanceof \Iterator:
                    return $this->iterable;

                case $this->iterable instanceof \Traversable:
                    return new \IteratorIterator($this->iterable);

                case is_array($this->iterable):
                    return new \ArrayIterator($this->iterable);
            }

            throw new \LogicException('Not an expected iterable type');
        }
    }
}
-----
<?php

declare(strict_types=1);

namespace Rector\Tests\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector\Fixture;

final class ThrowAfterExhaustiveSwitchInPropertyHook
{
    public function __construct(
        private iterable $iterable
    ) {
    }

    public \Iterator $iterator {
        get {
            switch (true) {
                case $this->iterable instanceof \Iterator:
                    return $this->iterable;

                case $this->iterable instanceof \Traversable:
                    return new \IteratorIterator($this->iterable);

                case is_array($this->iterable):
                    return new \ArrayIterator($this->iterable);
            }

            throw new \LogicException('Not an expected iterable type');
        }
    }
}
