<?php

namespace Rector\Tests\Php85\Rector\Class_\WakeupToUnserializeRector\Fixture;

final class ThrowException
{
    public function __wakeup(): void
    {
        throw new \BadMethodCallException('Cannot unserialize');
    }
}

?>
-----
<?php

namespace Rector\Tests\Php85\Rector\Class_\WakeupToUnserializeRector\Fixture;

final class ThrowException
{
    public function __unserialize(array $data): void
    {
        foreach ($data as $property => $value) {
            $property = array_last(explode("\x00", $property));
            if (property_exists($this, $property)) {
                $this->{$property} = $value;
            }
        }
        throw new \BadMethodCallException('Cannot unserialize');
    }
}

?>
