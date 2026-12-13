<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class KeepPositionOfFirstKey
{
    public function getColumns(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'email' => 'E-mail',
            // renamed
            'name' => 'Full name',
            'id' => 'Number',
        ];
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Array_\RemoveDuplicatedArrayKeyRector\Fixture;

class KeepPositionOfFirstKey
{
    public function getColumns(): array
    {
        return [
            'id' => 'Number',
            // renamed
            'name' => 'Full name',
            'email' => 'E-mail',
        ];
    }
}

?>
