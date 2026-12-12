<?php

namespace Rector\Tests\Issues\DollarCurlyArrayDimFetch\Fixture;

final class Fixture
{
    public function run(array $row, string $code)
    {
        echo "Hello ${row['name']}, your id is ${row[0]}";

        echo <<<TEXT
        Dear ${row['name']},
        your code starts with ${code[0]}
        TEXT;
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\DollarCurlyArrayDimFetch\Fixture;

final class Fixture
{
    public function run(array $row, string $code)
    {
        echo "Hello {$row['name']}, your id is {$row[0]}";

        echo <<<TEXT
        Dear {$row['name']},
        your code starts with {$code[0]}
        TEXT;
    }
}

?>
