<?php

namespace Rector\Tests\EarlyReturn\Rector\Return_\PreparedValueToEarlyReturnRector\Fixture;

class SkipSideEffectValue
{
    private array $errors = [];

    public function run(array $data): bool
    {
        $isValid = $this->validate($data);
        if ($this->errors !== []) {
            $isValid = false;
        }

        return $isValid;
    }

    private function validate(array $data): bool
    {
        if ($data === []) {
            $this->errors[] = 'empty';
        }

        return true;
    }
}

?>
