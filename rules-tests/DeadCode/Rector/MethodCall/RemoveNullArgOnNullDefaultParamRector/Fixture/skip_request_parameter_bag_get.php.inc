<?php

declare(strict_types=1);

namespace Rector\Tests\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector\Fixture;

use Symfony\Component\HttpFoundation\Request;

class SkipRequestParameterBagGet
{
    public function run(Request $request): void
    {
        $parentId = $request->query->get('parentId', null);
        $value = $request->get('value', null);
        $header = $request->headers->get('header', null);
    }
}
