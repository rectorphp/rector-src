<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

/**
 * An empty SimpleXMLElement and a GMP or BcMath\Number of 0 are false
 */
final class SkipObjectsThatMayBeFalse
{
    public function run(\SimpleXMLElement $xml, ?\GMP $number, ?\BcMath\Number $decimal): int
    {
        $attributes = $xml->attributes();
        if ($attributes) {
            return 1;
        }

        $children = $xml->children('urn:oasis:names:tc:opendocument:xmlns:office:1.0');
        if (! empty($children)) {
            return 2;
        }

        if ($number && $attributes) {
            return 3;
        }

        if ($decimal) {
            return 4;
        }

        return $number ? 5 : 0;
    }
}
