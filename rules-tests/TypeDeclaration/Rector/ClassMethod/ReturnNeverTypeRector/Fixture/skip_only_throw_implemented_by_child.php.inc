<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnNeverTypeRector\Fixture;

class SkipOnlyThrowImplementedByChild
{
    public function getLastCommitId()
    {
        throw new \RuntimeException('Not supported by this driver');
    }
}

class SkipOnlyThrowImplementedByChildPostgres extends SkipOnlyThrowImplementedByChild
{
    public function getLastCommitId()
    {
        return '0/16B3748';
    }
}
