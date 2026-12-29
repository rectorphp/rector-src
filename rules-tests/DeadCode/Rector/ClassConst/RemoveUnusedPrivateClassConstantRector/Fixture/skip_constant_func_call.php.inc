<?php

namespace Rector\Tests\DeadCode\Rector\ClassConst\RemoveUnusedPrivateClassConstantRector\Fixture;

final class SkipConstantFuncCall
{
    private const string API_KEYS = 'API_USERNAME';

    private const string LOG_KEYS = 'LOG_PREFIX';

    public function getKeys(string $section): string
    {
        return constant('self::' . strtoupper($section) . '_KEYS');
    }
}
