<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

use stdClass;

final class IgnoredOtherStatement
{
    private stdClass $settings;

    public function __construct(stdClass $settings)
    {
        $settings->load(); // @phpstan-ignore method.notFound
        $this->settings = $settings;
        // @phpstan-ignore method.notFound
        $settings->reload();
    }

    public function getSettings(): stdClass
    {
        return $this->settings;
    }
}

?>
-----
<?php

namespace Rector\Tests\Php81\Rector\Property\ReadOnlyPropertyRector\Fixture;

use stdClass;

final class IgnoredOtherStatement
{
    private readonly stdClass $settings;

    public function __construct(stdClass $settings)
    {
        $settings->load(); // @phpstan-ignore method.notFound
        $this->settings = $settings;
        // @phpstan-ignore method.notFound
        $settings->reload();
    }

    public function getSettings(): stdClass
    {
        return $this->settings;
    }
}

?>
