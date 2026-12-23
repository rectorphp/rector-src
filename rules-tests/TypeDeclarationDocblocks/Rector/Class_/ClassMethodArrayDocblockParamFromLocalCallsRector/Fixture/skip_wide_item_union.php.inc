<?php

namespace Rector\Tests\TypeDeclarationDocblocks\Rector\Class_\ClassMethodArrayDocblockParamFromLocalCallsRector\Fixture;

final class SkipWideItemUnion
{
    public function go()
    {
        $this->render(['label' => 'Payment']);
        $this->render(['count' => 5]);
        $this->render(['enabled' => true]);
        $this->render(['items' => new \ArrayIterator(['a'])]);
    }

    private function render(array $context = [])
    {
    }
}
