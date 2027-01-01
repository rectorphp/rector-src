<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddParamTypeSplFixedArrayRector\Fixture;

use PhpCsFixer\Tokenizer\Tokens;

final class PlainDoc
{
    /**
     * @param Tokens $tokens
     */
    public function someFunction(Tokens $tokens)
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\FunctionLike\AddParamTypeSplFixedArrayRector\Fixture;

use PhpCsFixer\Tokenizer\Token;
use PhpCsFixer\Tokenizer\Tokens;

final class PlainDoc
{
    /**
     * @param Tokens<Token> $tokens
     */
    public function someFunction(Tokens $tokens)
    {
    }
}

?>
