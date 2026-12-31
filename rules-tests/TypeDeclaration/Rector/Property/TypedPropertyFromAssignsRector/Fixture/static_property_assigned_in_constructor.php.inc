<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

final class StaticPropertyAssignedInConstructor
{
    private static $instance;

    private static $isBooted = false;

    private $createdAt;

    public function __construct()
    {
        self::$instance = $this;
        self::$isBooted = true;
        $this->createdAt = new \DateTime();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            throw new \RuntimeException('Not initialized');
        }

        return self::$instance;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector\Fixture;

final class StaticPropertyAssignedInConstructor
{
    private static ?self $instance = null;

    private static bool $isBooted = false;

    private \DateTime $createdAt;

    public function __construct()
    {
        self::$instance = $this;
        self::$isBooted = true;
        $this->createdAt = new \DateTime();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            throw new \RuntimeException('Not initialized');
        }

        return self::$instance;
    }
}

?>
