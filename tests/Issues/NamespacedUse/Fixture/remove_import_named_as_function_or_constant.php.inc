<?php

namespace Rector\Tests\Issues\NamespacedUse\Fixture;

use Illuminate\Support\Facades\Config;
use App\Enum\Status;

final class RemoveImportNamedAsFunctionOrConstant
{
    public function run()
    {
        return config('app.name') . STATUS;
    }
}

?>
-----
<?php

namespace Rector\Tests\Issues\NamespacedUse\Fixture;

final class RemoveImportNamedAsFunctionOrConstant
{
    public function run()
    {
        return config('app.name') . STATUS;
    }
}

?>
