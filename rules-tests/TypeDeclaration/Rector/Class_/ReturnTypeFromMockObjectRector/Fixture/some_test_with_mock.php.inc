<?php

declare(strict_types=1);

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ReturnTypeFromMockObjectRector\Fixture;

use PHPUnit\Framework\TestCase;

final class SomeTestWithMock extends TestCase
{
    public function createSomeMock()
    {
        return $this->createMock('SomeType');
    }
}

?>
-----
<?php

declare(strict_types=1);

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ReturnTypeFromMockObjectRector\Fixture;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class SomeTestWithMock extends TestCase
{
    public function createSomeMock(): MockObject
    {
        return $this->createMock('SomeType');
    }
}

?>
