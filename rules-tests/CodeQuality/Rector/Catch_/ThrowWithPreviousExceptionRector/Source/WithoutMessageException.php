<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class WithoutMessageException extends \Exception
{
    public function __construct(array $errors = [], int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct('Invalid data', $code, $previous);
    }
}
