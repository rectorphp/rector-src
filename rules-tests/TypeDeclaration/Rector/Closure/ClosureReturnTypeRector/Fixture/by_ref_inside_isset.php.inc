<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ByRefInsideIsset
{
    public function run()
    {
        $cache = [];

        return function (string $url) use (&$cache) {
            $cache[$url] = true;

            return isset($cache[$url]);
        };
    }

    public function runEmpty()
    {
        $cache = [];

        return function (string $url) use (&$cache) {
            $cache[$url] = true;

            return empty($cache[$url]);
        };
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector\Fixture;

final class ByRefInsideIsset
{
    public function run()
    {
        $cache = [];

        return function (string $url) use (&$cache): bool {
            $cache[$url] = true;

            return isset($cache[$url]);
        };
    }

    public function runEmpty()
    {
        $cache = [];

        return function (string $url) use (&$cache): bool {
            $cache[$url] = true;

            return empty($cache[$url]);
        };
    }
}

?>
