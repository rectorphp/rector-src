<?php

namespace Rector\Tests\Php72\Rector\FuncCall\CreateFunctionToAnonymousFunctionRector\Fixture;

class SkipParamNamedAsInterpolatedVariable
{
    public function run($caps)
    {
        // the outer $caps is spliced into the code, the parameter of the same name cannot import it
        create_function('$caps', "return '$caps';");
    }
}
