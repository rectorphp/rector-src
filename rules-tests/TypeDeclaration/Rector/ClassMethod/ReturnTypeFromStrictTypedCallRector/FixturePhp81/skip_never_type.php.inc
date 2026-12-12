<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedCallRector\FixturePhp81;

final class SkipNeverType
{
    public function run()
    {
        return $this->deny();
    }

    public function withCondition(bool $isAdmin)
    {
        if ($isAdmin) {
            return $this->deny();
        }

        return self::denyStatically();
    }

    private function deny(): never
    {
        throw new \RuntimeException();
    }

    private static function denyStatically(): never
    {
        throw new \RuntimeException();
    }
}
