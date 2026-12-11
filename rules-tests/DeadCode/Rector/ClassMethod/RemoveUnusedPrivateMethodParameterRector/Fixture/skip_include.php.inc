<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class SkipInclude
{
    public function run(array $config): void
    {
        $this->load($config);
    }

    private function load(&$config): void
    {
        include __DIR__ . '/config.php';
    }
}
