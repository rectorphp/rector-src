<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class SkipDefaultValueUsedBeforeIf
{
    public function run(string $content): array
    {
        $matches = [];

        preg_match_all('#\d+#', $content, $matches);
        if ($content === '') {
            $matches = [[]];
        }

        return $matches;
    }
}

?>
