<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class SkipItemAddedToCallResult
{
    public function run(): array
    {
        $data['user'] = $this->getUser();
        $data['user']['name'] = 'John';

        return $data;
    }

    private function getUser(): array
    {
        return ['id' => 1];
    }
}
