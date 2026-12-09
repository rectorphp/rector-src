<?php

namespace Rector\Tests\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector\Fixture;

final class SkipUsedAfterParentLoop
{
    public function run(array $addresses)
    {
        $exception = null;
        $response = null;

        foreach ($addresses as $address) {
            try {
                $response = $this->request($address);
                break;
            } catch (\RuntimeException $exception) {
            }
        }

        if ($response === null && $exception !== null) {
            throw $exception;
        }

        return $response;
    }

    private function request(string $address)
    {
    }
}
