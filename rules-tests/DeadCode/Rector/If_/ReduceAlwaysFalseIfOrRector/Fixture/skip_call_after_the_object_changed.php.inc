<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class TokenStreamOfSkipCallAfterTheObjectChanged
{
    private int $position = 0;

    public function __construct(private array $tokens)
    {
    }

    public function test(string $value): bool
    {
        return ($this->tokens[$this->position] ?? null) === $value;
    }

    public function expect(string $value): string
    {
        if (! $this->test($value)) {
            throw new \LogicException(sprintf('"%s" expected.', $value));
        }

        return $this->tokens[$this->position++];
    }
}

final class SkipCallAfterTheObjectChanged
{
    public function run(TokenStreamOfSkipCallAfterTheObjectChanged $stream): int
    {
        $count = 0;
        while (! ($stream->test('}') || $stream->test('%}'))) {
            $stream->expect(',');

            // the stream moved, so the call can return true now
            if ($stream->test('}') || $stream->test('%}')) {
                break;
            }

            ++$count;
        }

        return $count;
    }
}
