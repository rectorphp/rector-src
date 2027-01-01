<?php

namespace Rector\Tests\Issues\NamespacedUse\Fixture;

use App\Support;
use App\Settings;
use function App\helper;
use const App\LIMIT;

final class SkipImportUsedInQualifiedFunctionOrConstant
{
    public function run()
    {
        return Support\format(helper()) . Settings\TIMEOUT . LIMIT;
    }
}
