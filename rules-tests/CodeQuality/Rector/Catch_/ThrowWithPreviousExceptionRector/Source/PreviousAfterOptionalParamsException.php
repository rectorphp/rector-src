<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class PreviousAfterOptionalParamsException extends \Exception
{
    public function __construct(
        string $message,
        int $code,
        string $errorType,
        int $httpStatusCode = 400,
        ?string $hint = null,
        ?string $redirectUri = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
