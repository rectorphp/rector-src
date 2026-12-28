<?php

declare(strict_types=1);

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Source;

final class ArrayMessageException extends \Exception
{
    public function __construct(
        array $message = [],
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct(implode(', ', $message), $code, $previous);
    }
}
