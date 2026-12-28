<?php

namespace Rector\Tests\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector\Fixture;

class SkipPropertyChangedByParentCallParent
{
    protected ?array $config = null;

    protected function load(): void
    {
        $this->config = ['debug' => true];
    }
}

final class SkipPropertyChangedByParentCall extends SkipPropertyChangedByParentCallParent
{
    public function get(): array
    {
        if ($this->config === null) {
            parent::load();
        }

        if ($this->config === null) {
            throw new \RuntimeException('Config is missing');
        }

        return $this->config;
    }
}
