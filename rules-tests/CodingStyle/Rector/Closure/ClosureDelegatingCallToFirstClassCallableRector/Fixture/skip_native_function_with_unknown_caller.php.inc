<?php

namespace Rector\Tests\CodingStyle\Rector\Closure\ClosureDelegatingCallToFirstClassCallableRector\Fixture;

final class SkipNativeFunctionWithUnknownCaller
{
    public function run()
    {
        // called with 3 args, but ucfirst() accepts only one
        return ['choice_label' => static function ($choice) {
            return ucfirst($choice);
        }];
    }
}
