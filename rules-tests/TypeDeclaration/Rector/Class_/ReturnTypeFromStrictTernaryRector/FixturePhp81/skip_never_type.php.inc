<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ReturnTypeFromStrictTernaryRector\FixturePhp81;

final class SkipNeverType
{
    public function run(bool $isAdmin)
    {
        return $isAdmin ? $this->notFound() : $this->deny();
    }

    private function notFound(): never
    {
        throw new \RuntimeException();
    }

    private function deny(): never
    {
        throw new \RuntimeException();
    }
}
