<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CanonicalHeaderNameRector\Fixture;

function skipEscapedInterpolatedString(string $id)
{
    header("etag: \"$id\"");
    header("x-price: \$x $id");
    header(<<<TXT
        x-request-id: $id
        TXT);
}

?>
