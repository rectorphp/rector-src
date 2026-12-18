<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\CanonicalHeaderNameRector\Fixture;

function skipNotLowercaseName(string $header, string $value)
{
    header('X-Request-Id: abc');
    header('ETag: "abc"');
    header('WWW-Authenticate: Basic');
    header('DNT: 1');
    header('HTTP/1.1 404 Not Found');
    header('x-request-id : abc');
    header('x-request-id');
    header('x-request-id' . ': ' . $value);
    header($header);
    header("$header: $value");
    header(replace: false, header: 'x-request-id: abc');
    header_remove('x-request-id');
    $callable = header(...);
}

?>
