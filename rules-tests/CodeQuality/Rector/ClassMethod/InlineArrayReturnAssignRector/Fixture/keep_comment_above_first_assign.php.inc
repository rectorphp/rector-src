<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class KeepCommentAboveFirstAssign
{
    public function run()
    {
        // default values
        $person = [];
        $person['name'] = 'Timmy';
        $person['surname'] = 'Back';

        return $person;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class KeepCommentAboveFirstAssign
{
    public function run()
    {
        // default values
        return [
            'name' => 'Timmy',
            'surname' => 'Back',
        ];
    }
}

?>
