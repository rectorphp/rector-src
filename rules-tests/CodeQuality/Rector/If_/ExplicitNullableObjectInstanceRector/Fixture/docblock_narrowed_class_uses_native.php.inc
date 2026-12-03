<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class DocblockNarrowedClassUsesNative
{
    /**
     * @param \DateTime|null $dateTime
     */
    public function run(?\DateTimeInterface $dateTime)
    {
        if ($dateTime) {
            return 'yes';
        }

        return 'no';
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector\Fixture;

final class DocblockNarrowedClassUsesNative
{
    /**
     * @param \DateTime|null $dateTime
     */
    public function run(?\DateTimeInterface $dateTime)
    {
        if ($dateTime instanceof \DateTimeInterface) {
            return 'yes';
        }

        return 'no';
    }
}

?>
