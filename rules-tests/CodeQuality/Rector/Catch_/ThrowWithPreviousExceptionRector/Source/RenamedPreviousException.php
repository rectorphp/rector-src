<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class RenamedPreviousException extends \Exception
{
    public function __construct(
        int|string|null $retryAfter = null,
        int $code = 0,
        string $message = '',
        ?\Throwable $throwable = null
    ) {
        parent::__construct($message, $code, $throwable);
    }
}
