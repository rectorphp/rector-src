<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class SkipValueChangedBeforeIf
{
    private array $errors = [];

    public function run(bool $isSilent): array
    {
        $errors = $this->errors;
        $this->reset();

        if ($isSilent) {
            $errors = [];
        }

        return $errors;
    }

    private function reset(): void
    {
        $this->errors = [];
    }
}

?>
