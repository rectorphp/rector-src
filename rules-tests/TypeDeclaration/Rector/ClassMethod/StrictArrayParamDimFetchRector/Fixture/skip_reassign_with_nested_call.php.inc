<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipReassignWithNestedCall
{
    private function ellipsisTitle($text)
    {
        if (strlen($text) > 100) {
            $text = explode('<br>', wordwrap($text, 100, '<br>'));
            return $text[0] . '...';
        }

        return $text;
    }
}
