<?php

namespace Rector\Tests\Php80\Rector\Ternary\TernaryToNullsafeCoalesceRector\Fixture;

final class SkipVoidReturnLogger
{
    public function log(string $message): void
    {
        echo $message;
    }
}

final class SkipVoidReturn
{
    public ?SkipVoidReturnLogger $logger = null;

    public function report(string $message): void
    {
        null === $this->logger ? $this->fallback($message) : $this->logger->log($message);
    }

    private function fallback(string $message): void
    {
        echo 'fallback: ', $message;
    }
}
