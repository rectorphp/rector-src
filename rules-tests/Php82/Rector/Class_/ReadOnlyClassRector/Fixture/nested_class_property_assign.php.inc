<?php

namespace Rector\Tests\Php82\Rector\Class_\ReadOnlyClassRector\Fixture;

final class NestedClassPropertyAssign
{
    private readonly string $other;

    public function __construct(private readonly string $name)
    {
        $this->other = $name;
    }

    public function run(): object
    {
        return new class() {
            public function run()
            {
                $this->value = 1;
            }
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\Php82\Rector\Class_\ReadOnlyClassRector\Fixture;

final readonly class NestedClassPropertyAssign
{
    private string $other;

    public function __construct(private string $name)
    {
        $this->other = $name;
    }

    public function run(): object
    {
        return new class() {
            public function run()
            {
                $this->value = 1;
            }
        };
    }
}

?>
