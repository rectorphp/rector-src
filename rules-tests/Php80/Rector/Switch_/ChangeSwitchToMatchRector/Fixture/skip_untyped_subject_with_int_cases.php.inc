<?php

namespace Rector\Tests\Php80\Rector\Switch_\ChangeSwitchToMatchRector\Fixture;

final class SkipUntypedSubjectWithIntCases
{
    public function run($type): string
    {
        switch ($type) {
            case 1:
                return 'Card Game';
            case 4:
                return 'eShop';
            default:
                return 'unknown';
        }
    }
}
