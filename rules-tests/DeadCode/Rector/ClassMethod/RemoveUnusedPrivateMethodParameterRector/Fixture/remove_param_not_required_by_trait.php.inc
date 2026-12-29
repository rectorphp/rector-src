<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

trait FormatsOtherValue
{
    abstract private function format(string $value): string;

    public function show(string $value): string
    {
        return $this->format($value);
    }
}

final class RemoveParamNotRequiredByTrait
{
    use FormatsOtherValue;

    private function render(string $used, int $notUsed)
    {
        echo $used;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

trait FormatsOtherValue
{
    abstract private function format(string $value): string;

    public function show(string $value): string
    {
        return $this->format($value);
    }
}

final class RemoveParamNotRequiredByTrait
{
    use FormatsOtherValue;

    private function render(string $used)
    {
        echo $used;
    }
}

?>
