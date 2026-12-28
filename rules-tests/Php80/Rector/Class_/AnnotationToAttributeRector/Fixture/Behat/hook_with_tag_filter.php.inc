<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture\Behat;

final class HookWithTagFilter
{
    /**
     * @BeforeScenario @database
     */
    public function single(): void
    {
    }

    /**
     * @BeforeScenario @database&&~@slow
     */
    public function expression(): void
    {
    }

    /**
     * @BeforeScenario @database && @ui
     */
    public function spaces(): void
    {
    }

    /**
     * @BeforeScenario @database
     * @BeforeScenario @ui
     */
    public function more(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture\Behat;

final class HookWithTagFilter
{
    #[\Behat\Hook\BeforeScenario('@database')]
    public function single(): void
    {
    }

    #[\Behat\Hook\BeforeScenario('@database&&~@slow')]
    public function expression(): void
    {
    }

    #[\Behat\Hook\BeforeScenario('@database && @ui')]
    public function spaces(): void
    {
    }

    #[\Behat\Hook\BeforeScenario('@database')]
    #[\Behat\Hook\BeforeScenario('@ui')]
    public function more(): void
    {
    }
}

?>
