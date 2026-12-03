<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class DocblockOnlyBoolKeepsCast
{
    /**
     * @param bool $data
     */
    public function run($data)
    {
        return $data ? true : false;
    }

    /**
     * @param bool $data
     */
    public function runNegated($data)
    {
        return ! $data ? false : true;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\Ternary\UnnecessaryTernaryExpressionRector\Fixture;

final class DocblockOnlyBoolKeepsCast
{
    /**
     * @param bool $data
     */
    public function run($data)
    {
        return (bool) $data;
    }

    /**
     * @param bool $data
     */
    public function runNegated($data)
    {
        return (bool) $data;
    }
}

?>
