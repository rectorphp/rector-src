<?php

namespace Rector\Tests\Php74\Rector\Assign\NullCoalescingOperatorRector\Fixture;

final class NullCheckTernary
{
    private $cache;

    public function run($value, $encoding, $name)
    {
        $value = $value === null ? 'null' : $value;
        $encoding = null === $encoding ? mb_internal_encoding() : $encoding;
        $this->cache = $this->cache !== null ? $this->cache : [];
        $name = isset($name) ? $name : 'anonymous';
    }
}

?>
-----
<?php

namespace Rector\Tests\Php74\Rector\Assign\NullCoalescingOperatorRector\Fixture;

final class NullCheckTernary
{
    private $cache;

    public function run($value, $encoding, $name)
    {
        $value ??= 'null';
        $encoding ??= mb_internal_encoding();
        $this->cache ??= [];
        $name ??= 'anonymous';
    }
}

?>
