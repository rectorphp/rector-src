<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class MoveTextBelowEmptyLine
{
    /**
     * @param string $name the name of the alias
     * @return string
     *
     * An alias from a trait use.
     * E.g. a renamed method.
     *
     * It has no body.
     */
    public function onlyTags(string $name): string
    {
    }

    /**
     * Analyzes the method.
     *
     * @param string $name
     * The name of the method
     *
     * @return void
     *
     * TODO: deduplicate code.
     *
     * @internal
     */
    public function withSummary(string $name): void
    {
    }

    /**
     * Clears the list.
     * @param string $name the name
     * @return void
     *
     * Call this first.
     */
    public function summaryRightAboveTag(string $name): void
    {
    }

    /**
     * @return void
     *
     * Call this first.
     */
    public function noTagAbove(string $name): void
    {
    }

    /**
     * Clears the list.
     *
     * @return void
     *
     * Call this first.
     * @internal
     */
    public function tagBelow(string $name): void
    {
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector\Fixture;

final class MoveTextBelowEmptyLine
{
    /**
     * An alias from a trait use.
     * E.g. a renamed method.
     *
     * It has no body.
     *
     * @param string $name the name of the alias
     */
    public function onlyTags(string $name): string
    {
    }

    /**
     * Analyzes the method.
     *
     * TODO: deduplicate code.
     *
     * @param string $name
     * The name of the method
     *
     * @internal
     */
    public function withSummary(string $name): void
    {
    }

    /**
     * Clears the list.
     *
     * Call this first.
     *
     * @param string $name the name
     */
    public function summaryRightAboveTag(string $name): void
    {
    }

    /**
     * Call this first.
     */
    public function noTagAbove(string $name): void
    {
    }

    /**
     * Clears the list.
     *
     * Call this first.
     *
     * @internal
     */
    public function tagBelow(string $name): void
    {
    }
}

?>
