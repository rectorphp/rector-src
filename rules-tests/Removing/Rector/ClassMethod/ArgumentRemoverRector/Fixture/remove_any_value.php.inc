<?php

namespace Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Fixture;

use Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Source\Persister;

final class RemoveAnyValue
{
    public function run(Persister $persister)
    {
        $persister->flush(new \stdClass());
    }
}

?>
-----
<?php

namespace Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Fixture;

use Rector\Tests\Removing\Rector\ClassMethod\ArgumentRemoverRector\Source\Persister;

final class RemoveAnyValue
{
    public function run(Persister $persister)
    {
        $persister->flush();
    }
}

?>
