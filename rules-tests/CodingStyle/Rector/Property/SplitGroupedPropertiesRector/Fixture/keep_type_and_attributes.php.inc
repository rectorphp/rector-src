<?php

namespace Rector\Tests\CodingStyle\Rector\Property\SplitGroupedPropertiesRector\Fixture;

final class KeepTypeAndAttributes
{
    public int $width = 0, $height = 0;

    #[Inject]
    private readonly ?string $user, $password;
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\Property\SplitGroupedPropertiesRector\Fixture;

final class KeepTypeAndAttributes
{
    public int $width = 0;
    public int $height = 0;

    #[Inject]
    private readonly ?string $user;
    #[Inject]
    private readonly ?string $password;
}

?>
