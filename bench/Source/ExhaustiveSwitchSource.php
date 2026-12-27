<?php

declare(strict_types=1);

namespace Rector\Bench\Source;

/**
 * A throw below a switch that covers every value, in methods and in property hooks; PHPStan walks none of them.
 */
final class ExhaustiveSwitchSource
{
    public function __construct(
        private iterable $value
    ) {
    }

    public function make1(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 1));
    }

    public \Iterator $iterator1 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 1));
        }
    }

    public function make2(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 2));
    }

    public \Iterator $iterator2 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 2));
        }
    }

    public function make3(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 3));
    }

    public \Iterator $iterator3 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 3));
        }
    }

    public function make4(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 4));
    }

    public \Iterator $iterator4 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 4));
        }
    }

    public function make5(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 5));
    }

    public \Iterator $iterator5 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 5));
        }
    }

    public function make6(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 6));
    }

    public \Iterator $iterator6 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 6));
        }
    }

    public function make7(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 7));
    }

    public \Iterator $iterator7 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 7));
        }
    }

    public function make8(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 8));
    }

    public \Iterator $iterator8 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 8));
        }
    }

    public function make9(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 9));
    }

    public \Iterator $iterator9 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 9));
        }
    }

    public function make10(iterable $iterable): \Iterator
    {
        switch (true) {
            case $iterable instanceof \Iterator:
                return $iterable;
            case $iterable instanceof \Traversable:
                return new \IteratorIterator($iterable);
            case is_array($iterable):
                return new \ArrayIterator($iterable);
        }

        throw new \LogicException(sprintf('Not an iterable %d', 10));
    }

    public \Iterator $iterator10 {
        get {
            switch (true) {
                case $this->value instanceof \Iterator:
                    return $this->value;
                case $this->value instanceof \Traversable:
                    return new \IteratorIterator($this->value);
                case is_array($this->value):
                    return new \ArrayIterator($this->value);
            }

            throw new \LogicException(sprintf('Not an iterable %d', 10));
        }
    }
}
