<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class RetryAfterException extends \Exception
{
    public function __construct(
        int|string|null $retryAfter = null,
        string $message = '',
        ?\Throwable $previous = null,
        int $code = 0
    ) {
        parent::__construct($message, $code, $previous);
    }
}
