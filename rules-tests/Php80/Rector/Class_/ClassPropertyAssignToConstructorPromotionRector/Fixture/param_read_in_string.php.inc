<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ParamReadInString
{
    private array $items;

    private object $user;

    public function __construct(array $items, object $user)
    {
        $this->items = $items;
        $this->user = $user;

        echo "first $items[0], key $items[key], quoted {$items['key']}, last $items[-1]\t";
        echo "name $user->name, nullsafe $user?->name";
        echo `ls $items[0]`;
        echo <<<TEXT
            first $items[0]
              all
            TEXT;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

final class ParamReadInString
{
    public function __construct(private array $items, private object $user)
    {
        echo "first {$this->items[0]}, key {$this->items['key']}, quoted {$this->items['key']}, last {$this->items[-1]}\t";
        echo "name {$this->user->name}, nullsafe {$this->user?->name}";
        echo `ls {$this->items[0]}`;
        echo <<<TEXT
            first {$this->items[0]}
              all
            TEXT;
    }
}

?>
