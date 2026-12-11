<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedCallRector\Fixture;

final class BoolAndFalseUnion
{
    public function run($channel)
    {
        if ($channel) {
            return $this->join();
        }

        return $this->respond();
    }

    private function join(): bool
    {
        return true;
    }

    private function respond(): int|false
    {
        return fwrite(STDOUT, 'message');
    }
}
?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromStrictTypedCallRector\Fixture;

final class BoolAndFalseUnion
{
    public function run($channel): bool|int
    {
        if ($channel) {
            return $this->join();
        }

        return $this->respond();
    }

    private function join(): bool
    {
        return true;
    }

    private function respond(): int|false
    {
        return fwrite(STDOUT, 'message');
    }
}
?>
