<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use PHPUnit\Framework\TestCase;

final class NonNullableMockObject extends TestCase
{
    private $someValue;

    protected function setUp(): void
    {
        $this->someValue = $this->createMock('SomeClass');
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class NonNullableMockObject extends TestCase
{
    private MockObject $someValue;

    protected function setUp(): void
    {
        $this->someValue = $this->createMock('SomeClass');
    }
}

?>
