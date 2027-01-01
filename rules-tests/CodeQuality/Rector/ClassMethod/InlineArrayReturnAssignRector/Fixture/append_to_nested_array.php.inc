<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class AppendToNestedArray
{
    public static function getSubscribedEvents(): array
    {
        $events['config.save'][] = ['onConfigSave', 255];
        $events['config.delete'][] = ['onConfigDelete', 255];
        $events['config.delete'][] = ['onConfigDeleteLate', -10];
        $events['config.rename'][] = 'onConfigRename';

        return $events;
    }

    public function appendAfterKey(): array
    {
        $items['name'] = 'John';
        $items[] = 'first';
        $items[5] = 'fifth';
        $items[] = 'next';

        return $items;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class AppendToNestedArray
{
    public static function getSubscribedEvents(): array
    {
        return [
            'config.save' => [['onConfigSave', 255]],
            'config.delete' => [['onConfigDelete', 255], ['onConfigDeleteLate', -10]],
            'config.rename' => ['onConfigRename'],
        ];
    }

    public function appendAfterKey(): array
    {
        return [
            'name' => 'John',
            'first',
            5 => 'fifth',
            'next',
        ];
    }
}

?>
