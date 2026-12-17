<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

final class SkipTrailingComment
{
    public function run()
    {
        $url = 'https://example.com/rss-1.xml'; // rss 1.0
        $url = 'https://example.com/rss-2.xml'; // rss 2.0
        $url = 'https://example.com/atom.xml'; // atom

        return $url;
    }
}
