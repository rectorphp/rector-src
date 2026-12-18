<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipParamUsedAsArrayKey
{
    private array $items = [];

    public function edit($line, string $description): void
    {
        $items = $this->items;

        if (isset($items[$line])) {
            $line = &$items[$line];
            $line['description'] = $description;
        }

        $this->items = $items;
    }
}
