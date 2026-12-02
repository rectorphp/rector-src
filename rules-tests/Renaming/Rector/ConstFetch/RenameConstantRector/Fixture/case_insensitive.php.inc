<?php

namespace Rector\Tests\Renaming\Rector\ConstFetch\RenameConstantRector\Fixture;

final class CaseInsensitive
{
    public function run()
    {
        return [mysql_assoc, Old_Constant];
    }
}

?>
-----
<?php

namespace Rector\Tests\Renaming\Rector\ConstFetch\RenameConstantRector\Fixture;

final class CaseInsensitive
{
    public function run()
    {
        return [MYSQLI_ASSOC, NEW_CONSTANT];
    }
}

?>
