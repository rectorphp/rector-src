<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class NullableString
{
    public function run(array $items, ?string $name)
    {
        if (isset($items[$name])) {
            return $items[$name];
        }

        $items[$name] = 'value';

        return $items[$name] ?? $items['other'];
    }
}

?>
-----
<?php

namespace Rector\Tests\Php85\Rector\ArrayDimFetch\NullArrayOffsetToEmptyStringRector\Fixture;

final class NullableString
{
    public function run(array $items, ?string $name)
    {
        if (isset($items[$name ?? ''])) {
            return $items[$name ?? ''];
        }

        $items[$name ?? ''] = 'value';

        return $items[$name ?? ''] ?? $items['other'];
    }
}

?>
