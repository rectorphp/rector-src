<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class NullCompareSimpleXmlElement
{
    public function run(\SimpleXMLElement $xml): bool
    {
        return $xml->attributes() !== null;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class NullCompareSimpleXmlElement
{
    public function run(\SimpleXMLElement $xml): bool
    {
        return $xml->attributes() instanceof \SimpleXMLElement;
    }
}

?>
