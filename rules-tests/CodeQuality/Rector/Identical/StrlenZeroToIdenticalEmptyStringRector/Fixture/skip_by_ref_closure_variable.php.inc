<?php

namespace Rector\Tests\CodeQuality\Rector\Identical\StrlenZeroToIdenticalEmptyStringRector\Fixture;

final class SkipByRefClosureVariable
{
    public array $log = [];

    /** @param resource $stream */
    public function feed($stream, string $payload)
    {
        $offset = 0;

        return function () use ($stream, $payload, &$offset): void {
            $written = \is_resource($stream) ? \fwrite($stream, \substr($payload, $offset, 3)) : false;
            if (\is_int($written)) {
                $offset += $written;
            }

            if (false !== $written && $offset < \strlen($payload)) {
                $this->log[] = 'more to write';

                return;
            }

            $this->log[] = 'done';
        };
    }
}
