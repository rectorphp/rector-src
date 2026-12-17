<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class PregReplaceCallbackString
{
    public function run(string $text)
    {
        return preg_replace_callback('#\w+#', static fn (array $matches) => strtoupper($matches[0]), $text);
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector\Fixture;

final class PregReplaceCallbackString
{
    public function run(string $text)
    {
        return preg_replace_callback('#\w+#', static fn (array $matches): string => strtoupper($matches[0]), $text);
    }
}

?>
