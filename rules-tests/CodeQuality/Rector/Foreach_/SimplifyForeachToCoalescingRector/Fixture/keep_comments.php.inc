<?php

namespace Rector\Tests\CodeQuality\Rector\Foreach_\SimplifyForeachToCoalescingRector\Fixture;

final class KeepComments
{
    private array $oldToNewOption = [];

    public function run(array $oldToNewFunctions, string $currentFunction)
    {
        // use the new name
        foreach ($oldToNewFunctions as $oldFunction => $newFunction) {
            if ($oldFunction === $currentFunction) {
                return $newFunction;
            }
        }

        // keep the old one
        return $currentFunction;
    }

    public function runAssign(\stdClass $node, string $currentOption)
    {
        // use the new option
        foreach ($this->oldToNewOption as $oldOption => $newOption) {
            // the current one only
            if ($currentOption === $oldOption) {
                $node->value = $newOption;
            }
        }
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Foreach_\SimplifyForeachToCoalescingRector\Fixture;

final class KeepComments
{
    private array $oldToNewOption = [];

    public function run(array $oldToNewFunctions, string $currentFunction)
    {
        // use the new name
        // keep the old one
        return $oldToNewFunctions[$currentFunction] ?? $currentFunction;
    }

    public function runAssign(\stdClass $node, string $currentOption)
    {
        // use the new option
        // the current one only
        $node->value = $this->oldToNewOption[$currentOption] ?? $node->value;
    }
}

?>
