<?php

namespace Rector\Tests\Php80\Rector\ClassMethod\AddParamBasedOnParentClassMethodRector\Fixture;

class ParentWithMoreParams
{
    public function find($id, $columns = ['*'], $options = [])
    {
    }
}

class SkipChildVariadicParam extends ParentWithMoreParams
{
    public function find(...$args)
    {
        return parent::find(...$args);
    }
}

class SkipChildVariadicParamAfterOther extends ParentWithMoreParams
{
    public function find($id, ...$args)
    {
        return parent::find($id, ...$args);
    }
}
