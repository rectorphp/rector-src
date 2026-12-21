<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

final class SkipForeachKeyOrValueProperty
{
    private string $currentId;

    private object $currentDefinition;

    /**
     * @param array<string, object> $definitions
     */
    public function process(array $definitions): void
    {
        foreach ($definitions as $this->currentId => $this->currentDefinition) {
            $this->processValue();
        }
    }

    private function processValue(): string
    {
        return $this->currentId . $this->currentDefinition::class;
    }
}
