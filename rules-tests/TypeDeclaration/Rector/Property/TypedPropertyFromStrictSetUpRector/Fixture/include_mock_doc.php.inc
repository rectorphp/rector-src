<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromStrictSetUpRector\Fixture;

use PHPUnit\Framework\TestCase;

final class IncludeMockDoc extends TestCase
{
    /** @var \DateTime */
    private $value;

    public function setUp(): void
    {
        parent::setUp();

        $this->value = $this->createMock(\DateTime::class);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromStrictSetUpRector\Fixture;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class IncludeMockDoc extends TestCase
{
    /** @var MockObject&\DateTime */
    private MockObject $value;

    public function setUp(): void
    {
        parent::setUp();

        $this->value = $this->createMock(\DateTime::class);
    }
}

?>
