<?php

namespace Rector\Tests\Php55\Rector\FuncCall\PregReplaceEModifierRector\Fixture;

class QuotedBackreferenceInString
{
    public function run($word)
    {
        return preg_replace('#a#e', "strtoupper('<b>\"\\0\"</b>');", $word);
    }
}

?>
-----
<?php

namespace Rector\Tests\Php55\Rector\FuncCall\PregReplaceEModifierRector\Fixture;

class QuotedBackreferenceInString
{
    public function run($word)
    {
        return preg_replace_callback('#a#', function ($matches) {
            return strtoupper('<b>"' . $matches[0] . '"</b>');
        }, $word);
    }
}

?>
