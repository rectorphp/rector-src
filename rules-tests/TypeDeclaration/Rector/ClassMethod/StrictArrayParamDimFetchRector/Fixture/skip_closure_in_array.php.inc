<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipClosureInArray
{
    public function definition(): array
    {
        return [
            'options' => function ($attributes) {
                return $attributes['name'] . '-options';
            },
        ];
    }
}
