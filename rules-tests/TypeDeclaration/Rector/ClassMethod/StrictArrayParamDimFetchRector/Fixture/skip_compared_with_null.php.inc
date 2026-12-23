<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipComparedWithNull
{
    public function earlyReturn($data)
    {
        if ($data === null) {
            return 'nothing';
        }

        return $data['name'];
    }

    public function yoda($data)
    {
        return null !== $data ? $data['name'] : 'nothing';
    }

    public function loose($data)
    {
        return $data == null ? 'nothing' : $data['name'];
    }

    public function compareWithFalse($row)
    {
        return $row === false ? 'nothing' : $row['name'];
    }
}
