<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class SkipForeachArrayKey
{
    public function run(string $code): void
    {
        $rates = [];
        $rates[$code] = 100;

        foreach ($rates as $methodCode => $rate) {
            // key "1" is int here
            $this->setMethod((string) $methodCode);
        }

        foreach ($rates as $methodCode => $rate) {
            $methodCode = (string) $methodCode;
            $this->setMethod($methodCode);
        }
    }

    private function setMethod(string $code): void
    {
    }
}
