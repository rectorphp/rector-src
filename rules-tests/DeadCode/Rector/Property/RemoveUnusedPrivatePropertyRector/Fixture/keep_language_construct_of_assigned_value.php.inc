<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepLanguageConstructOfAssignedValue
{
    private $received;

    private $config;

    public function run(): \Generator
    {
        $this->received = yield 1;
    }

    public function load(): void
    {
        $this->config = include __DIR__ . '/config.php';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector\Fixture;

final class KeepLanguageConstructOfAssignedValue
{
    public function run(): \Generator
    {
        yield 1;
    }

    public function load(): void
    {
        include __DIR__ . '/config.php';
    }
}

?>
