<?php

declare(strict_types=1);

namespace Rector\Tests\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector\Source;

trait FourthTrait
{
    public function another(): string
    {
        return 'qux';
    }
}
