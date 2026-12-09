<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\AddTestsVoidReturnTypeWhereNoReturnRector\Fixture;

use PHPUnit\Framework\TestCase;

abstract class TestMethodsInAbstractTestCase extends TestCase
{
    public function testItems()
    {
        $this->assertTrue(true);
    }

    public function testEmpty()
    {
    }

    public function testThrows()
    {
        throw new \RuntimeException('Not ready');
    }

    public function getItems()
    {
        $this->items = [];
    }
}
?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\AddTestsVoidReturnTypeWhereNoReturnRector\Fixture;

use PHPUnit\Framework\TestCase;

abstract class TestMethodsInAbstractTestCase extends TestCase
{
    public function testItems(): void
    {
        $this->assertTrue(true);
    }

    public function testEmpty(): void
    {
    }

    public function testThrows(): void
    {
        throw new \RuntimeException('Not ready');
    }

    public function getItems()
    {
        $this->items = [];
    }
}
?>
