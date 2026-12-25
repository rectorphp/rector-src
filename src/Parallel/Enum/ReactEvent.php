<?php

declare(strict_types=1);

namespace Rector\Parallel\Enum;

final class ReactEvent
{
    public const string EXIT = 'exit';

    public const string DATA = 'data';

    public const string ERROR = 'error';

    public const string CONNECTION = 'connection';

    public const string CLOSE = 'close';
}
