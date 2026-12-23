<?php

namespace Rector\Tests\CodingStyle\Rector\String_\UseClassKeywordForClassNameResolutionRector\Fixture;

final class KeepLeadingBackslash
{
    public function run(): string
    {
        return 'namespace App; $callback = \\Closure::bind($function, null);';
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\String_\UseClassKeywordForClassNameResolutionRector\Fixture;

final class KeepLeadingBackslash
{
    public function run(): string
    {
        return 'namespace App; $callback = \\' . \Closure::class . '::bind($function, null);';
    }
}

?>
