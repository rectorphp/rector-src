<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class SkipCommentAboveItem
{
    public function run()
    {
        $person = [];
        // first name only
        $person['name'] = 'Timmy';
        $person['surname'] = 'Back';

        return $person;
    }
}
