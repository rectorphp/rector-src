<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture\Behat;

final class TagInsideValue
{
    /**
     * @Then I see @tom in the list
     */
    public function middle(): void
    {
    }

    /**
     * @Then I see @tom
     *
     * Added today
     */
    public function comment(): void
    {
    }

    /**
     * @Then I see @tom
     * @group list
     */
    public function anotherTag(): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\Php80\Rector\Class_\AnnotationToAttributeRector\Fixture\Behat;

final class TagInsideValue
{
    #[\Behat\Step\Then('I see @tom in the list')]
    public function middle(): void
    {
    }

    /**
     * Added today
     */
    #[\Behat\Step\Then('I see @tom')]
    public function comment(): void
    {
    }

    /**
     * @group list
     */
    #[\Behat\Step\Then('I see @tom')]
    public function anotherTag(): void
    {
    }
}

?>
