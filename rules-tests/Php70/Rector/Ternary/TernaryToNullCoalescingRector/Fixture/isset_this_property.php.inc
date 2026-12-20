<?php

namespace Rector\Tests\Php70\Rector\Ternary\TernaryToNullCoalescingRector\Fixture;

final class IssetThisProperty
{
    private ?string $name = null;

    public function run()
    {
        // isset($this->name) and $this->name ?? ... both throw without an object, so the property is converted
        return isset($this->name) ? $this->name : 'default';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php70\Rector\Ternary\TernaryToNullCoalescingRector\Fixture;

final class IssetThisProperty
{
    private ?string $name = null;

    public function run()
    {
        // isset($this->name) and $this->name ?? ... both throw without an object, so the property is converted
        return $this->name ?? 'default';
    }
}

?>
