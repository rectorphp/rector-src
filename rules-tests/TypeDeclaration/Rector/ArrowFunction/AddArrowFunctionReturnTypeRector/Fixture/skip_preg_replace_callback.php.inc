<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class SkipPregReplaceCallback
{
    public function run(array $range)
    {
        $lastDeliveredId = preg_replace_callback('#\d+$#', static fn (array $matches) => (int) $matches[0] + 1, array_key_last($range));

        return preg_replace_callback_array(['#\d+$#' => static fn (array $matches) => (int) $matches[0] + 1], $lastDeliveredId);
    }
}
