<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\Zebra;
use Old\Mailer;

final class SameShortName
{
    public function run(Mailer $mailer, Zebra $zebra): Mailer
    {
        return new Mailer();
    }
}
-----
<?php

namespace Rector\Tests\Issues\ImportAddedNames\Fixture;

use App\Zebra;
use Modern\Mailer;

final class SameShortName
{
    public function run(Mailer $mailer, Zebra $zebra): Mailer
    {
        return new Mailer();
    }
}
