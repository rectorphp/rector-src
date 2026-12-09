<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\AddTestsVoidReturnTypeWhereNoReturnRector\Fixture;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TestMethodsInNonFinalTestCase extends TestCase
{
    #[Test]
    public function itemsAreEmpty()
    {
    }

    public function testThrows()
    {
        throw new \RuntimeException('Not ready');
    }

    public function setItems()
    {
    }
}
?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\AddTestsVoidReturnTypeWhereNoReturnRector\Fixture;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TestMethodsInNonFinalTestCase extends TestCase
{
    #[Test]
    public function itemsAreEmpty(): void
    {
    }

    public function testThrows(): void
    {
        throw new \RuntimeException('Not ready');
    }

    public function setItems()
    {
    }
}
?>
