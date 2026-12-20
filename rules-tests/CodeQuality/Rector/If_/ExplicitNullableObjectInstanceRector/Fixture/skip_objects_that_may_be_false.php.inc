<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

/**
 * An empty SimpleXMLElement and a GMP of 0 are false
 */
final class SkipObjectsThatMayBeFalse
{
    public function run(\SimpleXMLElement $xml, ?\GMP $number): int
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

        return $number ? 4 : 0;
    }
}
