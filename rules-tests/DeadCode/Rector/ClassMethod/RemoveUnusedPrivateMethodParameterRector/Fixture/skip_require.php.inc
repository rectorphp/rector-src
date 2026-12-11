<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class SkipRequire
{
    public function run(): bool
    {
        return $this->authorize('location', ['id' => 5]);
    }

    private function authorize(string $type, array $vars): bool
    {
        $auth = false;
        require __DIR__ . '/' . $type . '/auth.php';

        return $auth;
    }
}
