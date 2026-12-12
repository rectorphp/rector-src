<?php

namespace Rector\Tests\DeadCode\Rector\Assign\RemoveDoubleAssignRector\Fixture;

final class SkipNextReassignWithNestedCall
{
    private bool $eof = false;

    public function propertyFetch($chunk)
    {
        $this->eof = true;
        $this->eof = ! $chunk->isTimeout();
    }

    public function superglobal($app)
    {
        $_SESSION = [];
        $_SESSION = (array) $app->restoreSession();
    }

    public function tryCatch($client)
    {
        try {
            $body = null;
            $body = (string) $client->getBody();
        } catch (\Exception) {
            return $body;
        }

        return $body;
    }
}
