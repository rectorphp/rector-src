<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class CodeAfterCustomParamException extends \Exception
{
    public function __construct(string $message = '', mixed $pid = null, int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
