<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CanonicalHeaderNameRector\Fixture;

function lowercaseName(string $id, string $value)
{
    header('x-request-id: abc');
    header("content-type: text/html");
    header('cache-control: ' . $value);
    header('location: /' . $id . '/edit', true, 302);
    header("x-request-id: $id");
    \header('vary: Accept');
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CanonicalHeaderNameRector\Fixture;

function lowercaseName(string $id, string $value)
{
    header('X-Request-Id: abc');
    header("Content-Type: text/html");
    header('Cache-Control: ' . $value);
    header('Location: /' . $id . '/edit', true, 302);
    header("X-Request-Id: $id");
    \header('Vary: Accept');
}

?>
