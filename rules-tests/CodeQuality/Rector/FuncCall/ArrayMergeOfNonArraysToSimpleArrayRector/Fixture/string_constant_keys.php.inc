<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayMergeOfNonArraysToSimpleArrayRector\Fixture;

final class StringConstantKeys
{
    private const string NAME = 'name';

    public function run()
    {
        return array_merge([self::NAME => 'first', 'plain'], [self::NAME => 'second', 'another']);
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\FuncCall\ArrayMergeOfNonArraysToSimpleArrayRector\Fixture;

final class StringConstantKeys
{
    private const string NAME = 'name';

    public function run()
    {
        return [self::NAME => 'first', 'plain', self::NAME => 'second', 'another'];
    }
}

?>
