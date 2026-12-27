<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class ForeachXmlElementKey
{
    public function run(\SimpleXMLElement $element): array
    {
        $names = [];
        foreach ($element as $name => $child) {
            $names[] = (string) $name;
        }

        return $names;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Cast\RecastingRemovalRector\Fixture;

final class ForeachXmlElementKey
{
    public function run(\SimpleXMLElement $element): array
    {
        $names = [];
        foreach ($element as $name => $child) {
            $names[] = $name;
        }

        return $names;
    }
}

?>
