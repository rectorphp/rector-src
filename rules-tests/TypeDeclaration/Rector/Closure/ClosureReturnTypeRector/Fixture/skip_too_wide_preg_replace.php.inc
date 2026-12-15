<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class SkipTooWidePregReplace
{
    public function run()
    {
        $codes = ['0000-0008', '00ad'];

        array_walk(
            $codes,
            function (&$code) {
                return $code = preg_replace('/[0-9a-f]{4}/', '\\x{$0}', $code);
            }
        );

        return $codes;
    }
}
