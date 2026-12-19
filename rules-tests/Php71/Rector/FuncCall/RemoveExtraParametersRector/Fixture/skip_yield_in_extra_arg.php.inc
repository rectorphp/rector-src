<?php

namespace Rector\Tests\Php71\Rector\FuncCall\RemoveExtraParametersRector\Fixture;

function log_value()
{
}

function consumer($value)
{
    log_value($value, yield);
}
