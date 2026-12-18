<?php

namespace Rector\Tests\CodeQuality\Rector\Assign\CombinedAssignRector\Fixture;

final class SkipStringOffset
{
    public function bitwise($bytes)
    {
        $bytes[0] = $bytes[0] & "\xFC";
        $bytes[1] = $bytes[1] | "\x80";

        return $bytes;
    }

    public function arithmetic(string $digits): string
    {
        $digits[0] = $digits[0] + 1;

        return $digits;
    }
}
