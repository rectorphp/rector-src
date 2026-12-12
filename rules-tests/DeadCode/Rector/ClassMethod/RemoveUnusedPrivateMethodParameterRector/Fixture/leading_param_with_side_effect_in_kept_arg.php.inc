<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class LeadingParamWithSideEffectInKeptArg
{
    public function run(array $queue)
    {
        while ($queue !== []) {
            $this->printLine('line', array_shift($queue));
        }
    }

    private function printLine(string $name, $value)
    {
        echo $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodParameterRector\Fixture;

final class LeadingParamWithSideEffectInKeptArg
{
    public function run(array $queue)
    {
        while ($queue !== []) {
            $this->printLine(array_shift($queue));
        }
    }

    private function printLine($value)
    {
        echo $value;
    }
}

?>
