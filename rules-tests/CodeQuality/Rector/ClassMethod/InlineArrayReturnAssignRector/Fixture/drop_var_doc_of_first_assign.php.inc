<?php

namespace Rector\Tests\CodeQuality\Rector\ClassMethod\InlineArrayReturnAssignRector\Fixture;

final class DropVarDocOfFirstAssign
{
    public function run()
    {
        /** @var array<string, string> $person */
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

final class DropVarDocOfFirstAssign
{
    public function run()
    {
        return [
            'name' => 'Timmy',
            'surname' => 'Back',
        ];
    }
}

?>
