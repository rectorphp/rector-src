<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class SkipValueUsedBeforeIf
{
    public function run(string $contents): string
    {
        $latestVersion = trim($contents);

        preg_match('#"version":[^"]*"([\d\.]+)"#', $latestVersion, $matches);
        if (! empty($matches[1])) {
            $latestVersion = $matches[1];
        }

        return $latestVersion;
    }
}

?>
