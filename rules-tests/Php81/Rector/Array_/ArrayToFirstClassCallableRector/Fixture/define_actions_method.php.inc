<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class DefineActionsMethod
{
    protected function defineActions(): array
    {
        return [
            'remove-2fa' => [$this, 'remove2fa'],
        ];
    }

    public function remove2fa()
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Array_\ArrayToFirstClassCallableRector\Fixture;

final class DefineActionsMethod
{
    protected function defineActions(): array
    {
        return [
            'remove-2fa' => $this->remove2fa(...),
        ];
    }

    public function remove2fa()
    {
    }
}

?>
